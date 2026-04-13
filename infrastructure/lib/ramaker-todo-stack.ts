import * as cdk from 'aws-cdk-lib';
import * as ec2 from 'aws-cdk-lib/aws-ec2';
import * as ecr from 'aws-cdk-lib/aws-ecr';
import * as ecs from 'aws-cdk-lib/aws-ecs';
import * as ecsPatterns from 'aws-cdk-lib/aws-ecs-patterns';
import * as rds from 'aws-cdk-lib/aws-rds';
import * as secretsManager from 'aws-cdk-lib/aws-secretsmanager';
import { Construct } from 'constructs';

export class RamakerTodoStack extends cdk.Stack {
    constructor(scope: Construct, id: string, props?: cdk.StackProps) {
        super(scope, id, props);

        // ── VPC ──────────────────────────────────────────────────────────────
        const vpc = new ec2.Vpc(this, 'Vpc', {
            maxAzs: 2,
            natGateways: 1,
        });

        // ── Database credentials (stored in Secrets Manager) ─────────────────
        const dbSecret = new secretsManager.Secret(this, 'DbSecret', {
            secretName: 'ramaker-todo/db-credentials',
            generateSecretString: {
                secretStringTemplate: JSON.stringify({ username: 'postgres' }),
                generateStringKey: 'password',
                excludePunctuation: true,
            },
        });

        // ── RDS PostgreSQL ────────────────────────────────────────────────────
        const dbSecurityGroup = new ec2.SecurityGroup(this, 'DbSecurityGroup', {
            vpc,
            description: 'Allow ECS tasks to connect to RDS',
        });

        const database = new rds.DatabaseInstance(this, 'Database', {
            engine: rds.DatabaseInstanceEngine.postgres({
                version: rds.PostgresEngineVersion.VER_16,
            }),
            instanceType: ec2.InstanceType.of(
                ec2.InstanceClass.T3,
                ec2.InstanceSize.MICRO,
            ),
            vpc,
            vpcSubnets: { subnetType: ec2.SubnetType.PRIVATE_WITH_EGRESS },
            securityGroups: [dbSecurityGroup],
            credentials: rds.Credentials.fromSecret(dbSecret),
            databaseName: 'ramaker_todo',
            deletionProtection: false,
            removalPolicy: cdk.RemovalPolicy.DESTROY,
            backupRetention: cdk.Duration.days(0),
        });

        // ── ECS Cluster ───────────────────────────────────────────────────────
        const cluster = new ecs.Cluster(this, 'Cluster', {
            vpc,
            clusterName: 'ramaker-todo',
        });

        // ── App security group ────────────────────────────────────────────────
        const appSecurityGroup = new ec2.SecurityGroup(this, 'AppSecurityGroup', {
            vpc,
            description: 'Ramaker Todo application',
        });

        dbSecurityGroup.addIngressRule(
            appSecurityGroup,
            ec2.Port.tcp(5432),
            'Allow ECS tasks to reach RDS',
        );

        // ── Fargate service + ALB ─────────────────────────────────────────────
        const fargateService = new ecsPatterns.ApplicationLoadBalancedFargateService(
            this,
            'FargateService',
            {
                cluster,
                serviceName: 'ramaker-todo-app',
                cpu: 256,
                memoryLimitMiB: 512,
                desiredCount: 1,
                minHealthyPercent: 100,
                maxHealthyPercent: 200,
                securityGroups: [appSecurityGroup],
                taskImageOptions: {
                    image: ecs.ContainerImage.fromRegistry(
                        '725227953268.dkr.ecr.us-west-2.amazonaws.com/ramaker-todo:latest',
                    ),
                    containerPort: 80,
                    environment: {
                        APP_ENV: 'production',
                        APP_DEBUG: 'false',
                        DB_CONNECTION: 'pgsql',
                        DB_HOST: database.instanceEndpoint.hostname,
                        DB_PORT: '5432',
                        DB_DATABASE: 'ramaker_todo',
                    },
                    secrets: {
                        DB_USERNAME: ecs.Secret.fromSecretsManager(dbSecret, 'username'),
                        DB_PASSWORD: ecs.Secret.fromSecretsManager(dbSecret, 'password'),
                        APP_KEY: ecs.Secret.fromSecretsManager(
                            secretsManager.Secret.fromSecretNameV2(
                                this,
                                'AppKeySecret',
                                'ramaker-todo/app-key',
                            ),
                        ),
                    },
                },
                publicLoadBalancer: true,
            },
        );

        fargateService.targetGroup.configureHealthCheck({
            path: '/login',
            healthyHttpCodes: '200',
        });

        // Allow the execution role to pull from ECR
        const repository = ecr.Repository.fromRepositoryName(this, 'AppRepository', 'ramaker-todo');
        repository.grantPull(fargateService.taskDefinition.executionRole!);

        // Allow the task role to read secrets
        dbSecret.grantRead(fargateService.taskDefinition.taskRole);

        // ── Outputs ───────────────────────────────────────────────────────────
        new cdk.CfnOutput(this, 'LoadBalancerDns', {
            value: fargateService.loadBalancer.loadBalancerDnsName,
            description: 'Application URL (ALB DNS)',
        });

        new cdk.CfnOutput(this, 'DatabaseEndpoint', {
            value: database.instanceEndpoint.hostname,
            description: 'RDS PostgreSQL endpoint',
        });
    }
}
