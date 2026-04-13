<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ramaker Todo</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gray-50 text-gray-900">

        <div class="min-h-screen flex flex-col">

            {{-- Nav --}}
            <header class="bg-white border-b border-gray-200">
                <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
                    <span class="text-xl font-bold text-gray-900">Ramaker & Associates Todo App</span>
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition">
                                Log in
                            </a>
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">
                                Register
                            </a>
                        @endauth
                    </nav>
                </div>
            </header>

            {{-- Hero --}}
            <main class="flex-1">
                <section class="max-w-5xl mx-auto px-6 py-20 text-center">
                    <h1 class="text-5xl font-bold text-gray-900 mb-5">
                        A simple ToDo app built to demo for Ramaker & Associates.
                    </h1>
                    <p class="text-lg text-black-500 max-w-2xl mx-auto mb-10">
                        Source code can be found in <a class="text-blue-500" href="https://github.com/adederich12/RamakerDemo">my GitHub</a>!
                    </p>
                    <p class="text-md text-gray-500 max-w-2xl mx-auto mb-10">
                        Built with Tailwind CSS, Alpine.js, Laravel 13, and Livewire — backed by PostgreSQL and
                        deployed on AWS ECS Fargate. Full REST API with Sanctum token authentication.
                    </p>
                    @guest
                        <div class="flex items-center justify-center gap-4">
                            <a href="{{ route('register') }}"
                               class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                                Get started
                            </a>
                            <a href="{{ route('login') }}"
                               class="px-6 py-3 bg-white text-gray-700 font-semibold rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                                Log in
                            </a>
                        </div>
                    @endguest
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-block px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition">
                            Go to Dashboard
                        </a>
                    @endauth
                </section>

                {{-- Features --}}
                <section class="bg-white border-y border-gray-200">
                    <div class="max-w-5xl mx-auto px-6 py-14 grid sm:grid-cols-3 gap-10 text-center">
                        <div>
                            <div class="text-2xl mb-3">&#x2713;</div>
                            <h3 class="font-semibold text-gray-900 mb-1">Todo management</h3>
                            <p class="text-sm text-gray-500">Create, edit, complete, and delete todos. Filter by All, Incomplete, or Done — live-updated with Livewire.</p>
                        </div>
                        <div>
                            <div class="text-2xl mb-3">&#x1F512;</div>
                            <h3 class="font-semibold text-gray-900 mb-1">User authentication</h3>
                            <p class="text-sm text-gray-500">Secure registration and login via Laravel Breeze. Every todo is scoped to the authenticated user.</p>
                        </div>
                        <div>
                            <div class="text-2xl mb-3">&#x1F310;</div>
                            <h3 class="font-semibold text-gray-900 mb-1">REST API</h3>
                            <p class="text-sm text-gray-500">Full CRUD API secured with Laravel Sanctum token authentication. Documented below.</p>
                        </div>
                    </div>
                </section>

                {{-- Infrastructure --}}
                <section class="max-w-5xl mx-auto px-6 py-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Infrastructure</h2>
                    <p class="text-gray-500 mb-8">
                        The entire stack — VPC, database, container service, load balancer, IAM roles, and secrets — is
                        defined as code using <span class="font-medium text-gray-700">AWS CDK (TypeScript)</span> and
                        deployed with a single command. No manual console work required.
                    </p>

                    <div class="overflow-hidden rounded-xl border border-gray-200 divide-y divide-gray-200">

                        <div class="bg-gray-50 px-5 py-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Compute &amp; Networking</span>
                        </div>

                        @foreach ([
                            ['ECS Fargate',              'Runs the containerised Laravel app — no EC2 instances or SSH access needed.'],
                            ['Application Load Balancer','Terminates HTTP traffic and forwards requests to healthy Fargate tasks.'],
                            ['Amazon VPC',               'Isolated network with public subnets for the ALB and private subnets for the app and database.'],
                            ['Amazon ECR',               'Stores versioned Docker images. The deploy script builds, tags, pushes, and triggers a rolling ECS update.'],
                        ] as [$service, $desc])
                            <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                                <span class="mt-0.5 inline-block text-xs font-bold px-2 py-0.5 rounded bg-orange-100 text-orange-700 whitespace-nowrap">AWS</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $service }}</p>
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach

                        <div class="bg-gray-50 px-5 py-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Data &amp; Secrets</span>
                        </div>

                        @foreach ([
                            ['RDS PostgreSQL 16',       'Managed relational database in a private subnet — never directly reachable from the internet.'],
                            ['Secrets Manager',         'Stores the Laravel APP_KEY and database credentials. Injected into the container at runtime; nothing sensitive is baked into the image.'],
                        ] as [$service, $desc])
                            <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                                <span class="mt-0.5 inline-block text-xs font-bold px-2 py-0.5 rounded bg-orange-100 text-orange-700 whitespace-nowrap">AWS</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $service }}</p>
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $desc }}</p>
                                </div>
                            </div>
                        @endforeach

                        <div class="bg-gray-50 px-5 py-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Infrastructure as Code</span>
                        </div>

                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="mt-0.5 inline-block text-xs font-bold px-2 py-0.5 rounded bg-indigo-100 text-indigo-700 whitespace-nowrap">CDK</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">AWS CDK (TypeScript)</p>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    The complete infrastructure is a single CloudFormation stack synthesised from TypeScript.
                                    <code class="bg-gray-100 text-gray-800 text-xs px-1.5 py-0.5 rounded">cdk deploy</code> provisions everything from scratch;
                                    <code class="bg-gray-100 text-gray-800 text-xs px-1.5 py-0.5 rounded">cdk destroy</code> tears it all down cleanly.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="mt-0.5 inline-block text-xs font-bold px-2 py-0.5 rounded bg-sky-100 text-sky-700 whitespace-nowrap">Docker</span>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Multi-stage Docker build</p>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    Four stages — <span class="font-mono text-xs">base</span>, <span class="font-mono text-xs">deps</span>,
                                    <span class="font-mono text-xs">build</span>, <span class="font-mono text-xs">production</span> — keep the
                                    final image lean: Composer and npm are not present at runtime.
                                </p>
                            </div>
                        </div>

                    </div>
                </section>

                {{-- API Docs --}}
                <section class="max-w-5xl mx-auto px-6 py-16 pt-0">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">REST API</h2>
                    <p class="text-gray-500 mb-8">
                        Authenticate via <code class="bg-gray-100 text-gray-800 text-sm px-1.5 py-0.5 rounded">POST /api/login</code> to receive a bearer token.
                        Include it as <code class="bg-gray-100 text-gray-800 text-sm px-1.5 py-0.5 rounded">Authorization: Bearer &lt;token&gt;</code> on all subsequent requests.
                    </p>

                    @php
                    function methodBadge(string $method): string {
                        $classes = match($method) {
                            'GET'    => 'bg-green-100 text-green-700',
                            'POST'   => 'bg-blue-100 text-blue-700',
                            'PUT'    => 'bg-yellow-100 text-yellow-700',
                            'PATCH'  => 'bg-purple-100 text-purple-700',
                            'DELETE' => 'bg-red-100 text-red-700',
                            default  => 'bg-gray-100 text-gray-700',
                        };
                        return "mt-0.5 inline-block text-xs font-bold px-2 py-0.5 rounded font-mono $classes";
                    }
                    @endphp

                    <div class="overflow-hidden rounded-xl border border-gray-200 divide-y divide-gray-200">

                        {{-- Auth --}}
                        <div class="bg-gray-50 px-5 py-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Authentication</span>
                        </div>

                        {{-- POST /api/login --}}
                        <div class="px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <div class="flex items-start gap-4">
                                <span class="{{ methodBadge('POST') }}">POST</span>
                                <div class="flex-1">
                                    <code class="text-sm font-mono text-gray-800">/api/login</code>
                                    <p class="text-sm text-gray-500 mt-0.5">Authenticate and receive an API token.</p>
                                </div>
                            </div>
                            <div class="mt-3 ml-12">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Request body</p>
                                <pre class="text-xs bg-gray-50 border border-gray-200 rounded-lg p-3 text-gray-700 font-mono leading-relaxed">{{ json_encode(['email' => 'user@example.com', 'password' => 'secret'], JSON_PRETTY_PRINT) }}</pre>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mt-3 mb-1">Response</p>
                                <pre class="text-xs bg-gray-50 border border-gray-200 rounded-lg p-3 text-gray-700 font-mono leading-relaxed">{{ json_encode(['token' => '1|abc123...', 'user' => ['id' => 1, 'name' => 'Alex', 'email' => 'user@example.com']], JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>

                        {{-- POST /api/logout --}}
                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="{{ methodBadge('POST') }}">POST</span>
                            <div class="flex-1">
                                <code class="text-sm font-mono text-gray-800">/api/logout</code>
                                <p class="text-sm text-gray-500 mt-0.5">Revoke the current API token. No request body required.</p>
                            </div>
                            <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                        </div>

                        {{-- Todos --}}
                        <div class="bg-gray-50 px-5 py-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Todos</span>
                        </div>

                        {{-- GET /api/todos --}}
                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="{{ methodBadge('GET') }}">GET</span>
                            <div class="flex-1">
                                <code class="text-sm font-mono text-gray-800">/api/todos</code>
                                <p class="text-sm text-gray-500 mt-0.5">List all todos for the authenticated user. No request body required.</p>
                            </div>
                            <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                        </div>

                        {{-- POST /api/todos --}}
                        <div class="px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <div class="flex items-start gap-4">
                                <span class="{{ methodBadge('POST') }}">POST</span>
                                <div class="flex-1">
                                    <code class="text-sm font-mono text-gray-800">/api/todos</code>
                                    <p class="text-sm text-gray-500 mt-0.5">Create a new todo.</p>
                                </div>
                                <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                            </div>
                            <div class="mt-3 ml-12">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Request body</p>
                                <pre class="text-xs bg-gray-50 border border-gray-200 rounded-lg p-3 text-gray-700 font-mono leading-relaxed">{{ json_encode(['title' => 'Buy groceries'], JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>

                        {{-- PUT /api/todos/{id} --}}
                        <div class="px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <div class="flex items-start gap-4">
                                <span class="{{ methodBadge('PUT') }}">PUT</span>
                                <div class="flex-1">
                                    <code class="text-sm font-mono text-gray-800">/api/todos/{id}</code>
                                    <p class="text-sm text-gray-500 mt-0.5">Update a todo's title.</p>
                                </div>
                                <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                            </div>
                            <div class="mt-3 ml-12">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Request body</p>
                                <pre class="text-xs bg-gray-50 border border-gray-200 rounded-lg p-3 text-gray-700 font-mono leading-relaxed">{{ json_encode(['title' => 'Updated title'], JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>

                        {{-- PATCH /api/todos/{id}/complete --}}
                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="{{ methodBadge('PATCH') }}">PATCH</span>
                            <div class="flex-1">
                                <code class="text-sm font-mono text-gray-800">/api/todos/{id}/complete</code>
                                <p class="text-sm text-gray-500 mt-0.5">Toggle a todo's completed status. No request body required.</p>
                            </div>
                            <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                        </div>

                        {{-- DELETE /api/todos/{id} --}}
                        <div class="flex items-start gap-4 px-5 py-4 bg-white hover:bg-gray-50 transition">
                            <span class="{{ methodBadge('DELETE') }}">DELETE</span>
                            <div class="flex-1">
                                <code class="text-sm font-mono text-gray-800">/api/todos/{id}</code>
                                <p class="text-sm text-gray-500 mt-0.5">Delete a todo. No request body required.</p>
                            </div>
                            <span class="mt-0.5 text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium whitespace-nowrap">Auth required</span>
                        </div>

                    </div>
                </section>
            </main>

            {{-- Footer --}}
            <footer class="border-t border-gray-200 bg-white">
                <div class="max-w-5xl mx-auto px-6 py-6 flex items-center justify-between text-sm text-gray-400">
                    <span>Ramaker Todo &mdash; TALL Stack Demo</span>
                    <span>Laravel 13 &middot; Livewire &middot; Tailwind &middot; AWS ECS</span>
                </div>
            </footer>

        </div>

    </body>
</html>
