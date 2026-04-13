#!/usr/bin/env node
import * as cdk from 'aws-cdk-lib';
import { RamakerTodoStack } from '../lib/ramaker-todo-stack';

const app = new cdk.App();

new RamakerTodoStack(app, 'RamakerTodoStack', {
    env: {
        account: process.env.CDK_DEFAULT_ACCOUNT,
        region: process.env.CDK_DEFAULT_REGION ?? 'us-east-1',
    },
    description: 'Ramaker Todo Application — ECS Fargate + RDS PostgreSQL + ALB',
});
