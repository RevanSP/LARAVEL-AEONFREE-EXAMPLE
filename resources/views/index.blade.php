<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LARAVEL AEONFREE</title>
    <link rel="icon"
        href="https://raw.githubusercontent.com/SAWARATSUKI/KawaiiLogos/refs/heads/main/Laravel/LaravelTransparent.png"
        type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        secondary: '#F9332A',
                    },
                },
            },
            plugins: [
                function({
                    addBase,
                    theme
                }) {
                    addBase({
                        '::-webkit-scrollbar': {
                            width: '12px',
                        },
                        '::-webkit-scrollbar-track': {
                            background: '#1B222A',
                        },
                        '::-webkit-scrollbar-thumb': {
                            background: '#15181D',
                            borderRadius: '3px',
                        },
                        '::-webkit-scrollbar-corner': {
                            background: '#1B222A',
                        },
                    });
                },
            ],
        }
    </script>
    <style>
        * {
            font-family: 'Google Sans', ui-sans-serif, system-ui, sans-serif;
            font-weight: 700;
            color: white;
        }

        /* Keep code readable: monospace font for code blocks and inline code */
        code,
        pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        }
    </style>
</head>

<body class="font-sans text-gray-800 min-h-screen bg-[#1B222A]">
    <div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
        <header class="shadow-md rounded-lg p-6 mb-4 bg-[#15181D] flex flex-col justify-center items-center">
            <img src="https://raw.githubusercontent.com/SAWARATSUKI/KawaiiLogos/refs/heads/main/Laravel/LaravelTransparent.png"
                class="w-40" alt="Laravel logo">
            <h1 class="text-3xl font-bold text-center text-secondary mt-4">Laravel on AeonFree</h1>
        </header>

        <main class="space-y-5">

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">RESPONSE HEADERS</h2>
                <pre class="p-0 rounded-md text-sm overflow-x-auto">
@foreach (headers_list() as $header)
{{ $header }}
@endforeach
</pre>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">CLONE REPOSITORY</h2>
                <p class="mb-4">Run these commands on your local machine:</p>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-2">
                    <li><code class="bg-[#1C232B] px-1 rounded">git clone
                            https://github.com/RevanSP/LARAVEL-AEONFREE-EXAMPLE.git</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">cd LARAVEL-AEONFREE-EXAMPLE</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">composer install</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">cp .env.example .env</code></li>
                    <li><code class="bg-[#1C232B] px-1 rounded">php artisan key:generate</code></li>
                </ol>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">1. CREATE AN AEONFREE ACCOUNT</h2>
                <p class="mb-4">
                    <a href="https://aeonfree.com/" class="text-secondary underline">AeonFree</a> is a free PHP +
                    MySQL hosting service with cPanel. It is great for testing and demo projects, but it is not meant
                    for serious production workloads.
                </p>
                <p class="mb-2">Free plan highlights:</p>
                <ul class="list-disc pl-6 text-white mb-4 space-y-1">
                    <li>PHP 8.2 and MySQL 8.0</li>
                    <li>5 GB disk space and unlimited bandwidth</li>
                    <li>1 FTP account and up to 400 MySQL databases</li>
                    <li>Full <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> support</li>
                    <li>Free subdomains and free SSL</li>
                </ul>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-3">
                    <li>
                        Sign up at <a href="https://web.aeonfree.com/signup"
                            class="text-secondary underline">https://web.aeonfree.com/signup</a>.
                    </li>
                    <li>
                        Activate your account using the activation email. It usually arrives within 1 to 5 minutes.
                    </li>
                    <li>
                        Log in at <a href="https://web.aeonfree.com/login"
                            class="text-secondary underline">https://web.aeonfree.com/login</a> and open your
                        dashboard.
                    </li>
                    <li>
                        Click <strong>Create New Hosting Account</strong>, then choose a
                        <strong>subdomain</strong> (or add your own domain). You can add more subdomains from cPanel
                        later.
                    </li>
                    <li>
                        Your hosting account details (including your cPanel login and FTP details) are sent to your
                        email. You can also open cPanel from the dashboard.
                    </li>
                </ol>
                <p class="mb-4">Inside cPanel you will use these tools:</p>
                <ul class="list-disc pl-6 text-white mb-4 space-y-1">
                    <li><strong>File Manager</strong>: to deploy your website.</li>
                    <li><strong>MySQL Databases</strong>: to create and configure your database.</li>
                    <li><strong>phpMyAdmin</strong>: to import your tables.</li>
                </ul>
                <p>
                    The free plan runs PHP 8.2, so use a Laravel version that supports it (Laravel 11 or 12). If your
                    cPanel has a PHP version selector, check the version and make sure the extensions Laravel needs
                    (such as <code class="bg-[#1C232B] px-1 rounded">mbstring</code>,
                    <code class="bg-[#1C232B] px-1 rounded">openssl</code>,
                    <code class="bg-[#1C232B] px-1 rounded">pdo_mysql</code> and
                    <code class="bg-[#1C232B] px-1 rounded">ctype</code>) are enabled.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">2. CREATE THE MYSQL DATABASE</h2>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-3">
                    <li>Open <strong>MySQL Databases</strong> in cPanel.</li>
                    <li>Enter a database name and create it. The hosting adds its own prefix to the name (for example
                        <code class="bg-[#1C232B] px-1 rounded">if0_12345678_mydb</code>).
                    </li>
                    <li>
                        Note down these values, you will need them for your <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> file:
                        <ul class="list-disc pl-6 mt-2 space-y-1">
                            <li><strong>Hostname</strong>, which looks like <code
                                    class="bg-[#1C232B] px-1 rounded">sqlXXX.example.com</code> (it is <u>not</u>
                                <code class="bg-[#1C232B] px-1 rounded">localhost</code>)
                            </li>
                            <li><strong>Port</strong>, normally <code class="bg-[#1C232B] px-1 rounded">3306</code></li>
                            <li><strong>Database name</strong> (with the prefix)</li>
                            <li><strong>Username</strong> (shown on the same page or in your account details)</li>
                            <li><strong>Password</strong> (usually your hosting account password, see your account
                                details email)</li>
                        </ul>
                    </li>
                </ol>
                <p>
                    Free hosting does not allow remote MySQL connections. The database only works from your hosted
                    site, so you cannot connect to it from your local machine.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">3. PREPARE YOUR PROJECT (LOCAL)</h2>
                <p class="mb-4">
                    Do not count on SSH, Composer, or <code class="bg-[#1C232B] px-1 rounded">php artisan</code>
                    on free hosting, so everything must be ready before you upload. Run these commands locally:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code># Install production dependencies (the vendor folder must be uploaded too)
composer install --no-dev --optimize-autoloader

# Build frontend assets, if your project uses Vite
npm install
npm run build

# Clear cached files that contain local paths
php artisan config:clear
php artisan route:clear
php artisan view:clear</code></pre>
                <p class="mb-4">
                    Then compress the <strong>contents</strong> of the project folder into a <code
                        class="bg-[#1C232B] px-1 rounded">.zip</code>
                    file. The folders <code class="bg-[#1C232B] px-1 rounded">app</code>,
                    <code class="bg-[#1C232B] px-1 rounded">public</code>,
                    <code class="bg-[#1C232B] px-1 rounded">vendor</code>,
                    <code class="bg-[#1C232B] px-1 rounded">artisan</code> and so on must sit at the root of the zip,
                    not inside an extra parent folder.
                </p>
                <ul class="list-disc pl-6 text-white mb-4 space-y-1">
                    <li>Exclude <code class="bg-[#1C232B] px-1 rounded">node_modules</code>, <code
                            class="bg-[#1C232B] px-1 rounded">.git</code>, and your local <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> (you will create a production one on the
                        server).</li>
                    <li>Make sure <code class="bg-[#1C232B] px-1 rounded">public/.htaccess</code> (Laravel's default) is
                        included.</li>
                    <li>Make sure the files in <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code> (such as
                        <code class="bg-[#1C232B] px-1 rounded">config.php</code>) are removed, or the server will use
                        your local settings.
                    </li>
                </ul>
                <p class="mb-2">Example command on Linux/macOS:</p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto"><code>zip -r project.zip . -x "node_modules/*" ".git/*" ".env" "tests/*"</code></pre>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">4. INSTALL A FREE SSL CERTIFICATE</h2>
                <p class="mb-4">
                    The <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> file in the next step forces HTTPS, so
                    your site needs a working SSL certificate first. Otherwise browsers will show an error instead of
                    your site. Follow AeonFree's guide:
                    <a href="https://blog.aeonfree.com/how-to-install-ssl-certificates-in-free-hosting/"
                        class="text-secondary underline">https://blog.aeonfree.com/how-to-install-ssl-certificates-in-free-hosting/</a>
                </p>
                <p>
                    If you want to test before the certificate is ready, remove the "Force HTTPS" block from the
                    <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> file and add it back later.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">5. CREATE THE .htaccess FILE</h2>
                <p class="mb-4">
                    In cPanel, open <strong>File Manager</strong> and go to the <code
                        class="bg-[#1C232B] px-1 rounded">htdocs</code>
                    folder of your domain. This is where your website goes. Delete the default placeholder files (such
                    as <code class="bg-[#1C232B] px-1 rounded">index.html</code>), then create a file named
                    <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> directly inside
                    <code class="bg-[#1C232B] px-1 rounded">htdocs</code> with this content:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>&lt;IfModule mod_mime.c&gt;
    AddType application/javascript .js
    AddType application/manifest+json .webmanifest
&lt;/IfModule&gt;

&lt;IfModule mod_headers.c&gt;
    &lt;FilesMatch "^service-worker\.js$"&gt;
        Header set Cache-Control "no-cache, no-store, must-revalidate"
        Header set Service-Worker-Allowed "/"
    &lt;/FilesMatch&gt;
&lt;/IfModule&gt;

&lt;IfModule mod_rewrite.c&gt;
    RewriteEngine On

    # Force HTTPS
    RewriteCond %{HTTPS} off
    RewriteCond %{HTTP:X-Forwarded-Proto} !https
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Serve uploaded files from storage/app/public (replaces php artisan storage:link)
    RewriteRule ^storage/(.*)$ /storage/app/public/$1 [END]

    # Send every other request to the Laravel public folder
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule (.*) /public/$1 [L]
&lt;/IfModule&gt;

&lt;IfModule mod_deflate.c&gt;
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE text/javascript
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/json
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE image/svg+xml
&lt;/IfModule&gt;</code></pre>
                <p class="mb-2">What this file does:</p>
                <ul class="list-disc pl-6 text-white space-y-1">
                    <li>The whole Laravel project lives inside <code class="bg-[#1C232B] px-1 rounded">htdocs</code>, so
                        the rewrite rules send every request to the <code
                            class="bg-[#1C232B] px-1 rounded">public</code> folder. This also keeps files like <code
                            class="bg-[#1C232B] px-1 rounded">.env</code> from being reachable in the browser.</li>
                    <li>The extra <code class="bg-[#1C232B] px-1 rounded">RewriteCond</code> line stops the rule from
                        rewriting <code class="bg-[#1C232B] px-1 rounded">/public/...</code> again and again.</li>
                    <li>The <code class="bg-[#1C232B] px-1 rounded">storage</code> rule replaces
                        <code class="bg-[#1C232B] px-1 rounded">php artisan storage:link</code>, which you cannot run
                        on free hosting.
                    </li>
                    <li>HTTPS is forced, so install the SSL certificate first (previous step).</li>
                    <li>The service worker and manifest rules are only needed if your app is a PWA. They are harmless
                        otherwise.</li>
                </ul>
                <p class="mt-4">
                    Tip: cPanel's File Manager hides dotfiles by default. Open <strong>Settings</strong> in the top
                    right corner and enable <strong>Show Hidden Files (dotfiles)</strong> to see
                    <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> and
                    <code class="bg-[#1C232B] px-1 rounded">.env</code>.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">6. UPLOAD YOUR WEBSITE</h2>
                <ol class="list-decimal pl-6 text-white mb-4 space-y-2">
                    <li>In <strong>File Manager</strong>, open the <code
                            class="bg-[#1C232B] px-1 rounded">htdocs</code> folder.</li>
                    <li>Click <strong>Upload</strong> in the top toolbar and select your project <code
                            class="bg-[#1C232B] px-1 rounded">.zip</code> file (see step 3).</li>
                    <li>When the upload finishes, go back to <code class="bg-[#1C232B] px-1 rounded">htdocs</code>,
                        select the zip file, and click <strong>Extract</strong> in the toolbar (or right-click the file
                        and choose <strong>Extract</strong>). Extract it into <code
                            class="bg-[#1C232B] px-1 rounded">htdocs</code> itself.</li>
                    <li>Delete the zip file after extracting.</li>
                    <li>Check that <code class="bg-[#1C232B] px-1 rounded">htdocs</code> contains <code
                            class="bg-[#1C232B] px-1 rounded">app</code>, <code
                            class="bg-[#1C232B] px-1 rounded">public</code>, <code
                            class="bg-[#1C232B] px-1 rounded">vendor</code>, <code
                            class="bg-[#1C232B] px-1 rounded">artisan</code> and the other project files, and that
                        <code class="bg-[#1C232B] px-1 rounded">.htaccess</code> from step 5 is still there.
                    </li>
                </ol>
                <p>
                    If the zip is too large for the browser upload, use FTP instead (for example with FileZilla). Your
                    FTP host, username and password are in your account details email and the dashboard. The free plan
                    includes one FTP account.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">7. CREATE AND CONFIGURE THE .env FILE</h2>
                <p class="mb-4">
                    Create a new file named <code class="bg-[#1C232B] px-1 rounded">.env</code> inside
                    <code class="bg-[#1C232B] px-1 rounded">htdocs</code> (the same folder as
                    <code class="bg-[#1C232B] px-1 rounded">artisan</code>) and fill it in:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>APP_NAME=Laravel
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-subdomain.example.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync</code></pre>
                <h3 class="text-xl mb-2 text-secondary">Database values</h3>
                <p class="mb-4">
                    Copy <code class="bg-[#1C232B] px-1 rounded">DB_HOST</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_PORT</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_DATABASE</code>,
                    <code class="bg-[#1C232B] px-1 rounded">DB_USERNAME</code> and
                    <code class="bg-[#1C232B] px-1 rounded">DB_PASSWORD</code> from the
                    <strong>MySQL Databases</strong> page (step 2).
                </p>
                <h3 class="text-xl mb-2 text-secondary">APP_KEY</h3>
                <p class="mb-2">
                    Generate the key on your local machine, then paste the value into the production
                    <code class="bg-[#1C232B] px-1 rounded">.env</code>. You can either run
                    <code class="bg-[#1C232B] px-1 rounded">php artisan key:generate</code> and copy
                    <code class="bg-[#1C232B] px-1 rounded">APP_KEY</code> from your local
                    <code class="bg-[#1C232B] px-1 rounded">.env</code>, or print a key without changing any file:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>php artisan key:generate --show</code></pre>
                <p class="mb-4">
                    Paste the full value, including the <code class="bg-[#1C232B] px-1 rounded">base64:</code> prefix:
                </p>
                <pre class="bg-[#1C232B] p-4 rounded-md text-sm overflow-x-auto mb-4"><code>APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx=</code></pre>
                <p>
                    Keep <code class="bg-[#1C232B] px-1 rounded">APP_DEBUG=false</code> on a live site. Only turn it
                    on briefly while you are debugging an error.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">8. IMPORT YOUR DATABASE</h2>
                <p class="mb-4">
                    You cannot rely on <code class="bg-[#1C232B] px-1 rounded">php artisan migrate</code> on the
                    server, so import your tables manually:
                </p>
                <ol class="list-decimal pl-6 text-white space-y-2">
                    <li>Export your local database as a <code class="bg-[#1C232B] px-1 rounded">.sql</code> file (for
                        example from local phpMyAdmin, after running your migrations and seeders).</li>
                    <li>Open <strong>phpMyAdmin</strong> from cPanel.</li>
                    <li>Select your database, open the <strong>Import</strong> tab, and upload the <code
                            class="bg-[#1C232B] px-1 rounded">.sql</code> file.</li>
                </ol>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">9. OPEN YOUR WEBSITE</h2>
                <p>
                    Once the <code class="bg-[#1C232B] px-1 rounded">.env</code> file is filled in, open your
                    subdomain in the browser. Your Laravel website is now live.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">DATABASE STATUS</h2>
                @if (isset($status))
                @if (str_contains($status, 'successfully'))
                <p class="text-green-500">{{ $status }}</p>
                <p class="text-blue-500"><strong>MySQL Version:</strong> {{ $version ?? '-' }}</p>
                <p class="text-blue-500"><strong>Host:</strong> {{ $host ?? '-' }}</p>
                <p class="text-blue-500 mb-4"><strong>Database Name:</strong> {{ $database ?? '-' }}</p>
                @else
                <p class="text-red-500">{{ $status }}</p>
                @if (isset($errorDetails))
                <p class="text-red-500 mb-4"><strong>Error Details:</strong> {{ $errorDetails }}</p>
                @endif
                @endif
                @else
                <p class="mb-4">Checking connection...</p>
                @endif
                <p class="mb-4">
                    The status above is either "Connected successfully!" or "Connection failed!". As mentioned
                    earlier, free hosting is not suitable for production use, but it is perfect for testing or
                    demo projects.
                </p>
                <p class="mb-4">
                    If you need file storage, you can use the free tier of a service such as Cloudinary, or store
                    uploads in <code class="bg-[#1C232B] px-1 rounded">storage/app/public</code> (served through the
                    <code class="bg-[#1C232B] px-1 rounded">/storage</code> rule above). Converting each uploaded
                    file to base64 in your CRUD controller also works, but it is not recommended.
                </p>
            </section>

            {{-- ============================================================ --}}
            <section class="shadow-md rounded-lg p-6 bg-[#15181D]">
                <h2 class="text-2xl font-semibold mb-4 text-secondary">TROUBLESHOOTING</h2>
                <ul class="list-disc pl-6 text-white space-y-3">
                    <li>
                        <strong>500 Server Error:</strong> check <code
                            class="bg-[#1C232B] px-1 rounded">storage/logs/laravel.log</code>.
                        Common causes are a missing <code class="bg-[#1C232B] px-1 rounded">vendor</code> folder, an
                        empty
                        <code class="bg-[#1C232B] px-1 rounded">APP_KEY</code>, a PHP version that is too old, a
                        missing PHP extension, or leftover cached files in
                        <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code>.
                    </li>
                    <li>
                        <strong>502 Bad Gateway:</strong> see AeonFree's guide at
                        <a href="https://aeonfree.com/support/fix-502-gateway-error"
                            class="text-secondary underline">https://aeonfree.com/support/fix-502-gateway-error</a>.
                    </li>
                    <li>
                        <strong>Redirect loop or 404 on every page:</strong> check that
                        <code class="bg-[#1C232B] px-1 rounded">htdocs/.htaccess</code> matches step 5 and that
                        <code class="bg-[#1C232B] px-1 rounded">public/.htaccess</code> exists.
                    </li>
                    <li>
                        <strong>Browser shows an SSL error:</strong> the certificate is not installed yet (step 4).
                        Remove the "Force HTTPS" block until it is.
                    </li>
                    <li>
                        <strong>Database connection failed:</strong> make sure <code
                            class="bg-[#1C232B] px-1 rounded">DB_HOST</code>
                        is the hostname shown in <strong>MySQL Databases</strong>, not
                        <code class="bg-[#1C232B] px-1 rounded">localhost</code>, and that the database name and
                        username include the prefix.
                    </li>
                    <li>
                        <strong>Changes to .env are ignored:</strong> delete the cached config file in
                        <code class="bg-[#1C232B] px-1 rounded">bootstrap/cache</code> (for example <code
                            class="bg-[#1C232B] px-1 rounded">config.php</code>).
                    </li>
                    <li>
                        <strong>Free hosting limits:</strong> plan for no SSH or Artisan, no queue workers (use
                        <code class="bg-[#1C232B] px-1 rounded">QUEUE_CONNECTION=sync</code>), no remote MySQL access,
                        and one FTP account.
                    </li>
                    <li>
                        <strong>Still stuck?</strong> Ask the community at
                        <a href="https://forum.aeonfree.com"
                            class="text-secondary underline">https://forum.aeonfree.com</a>.
                    </li>
                </ul>
            </section>

        </main>

        <footer class="mt-12 text-center text-gray-600">
            <p>ReiiV. All rights reserved.</p>
        </footer>
    </div>
</body>

</html>
