<?php
require_once __DIR__ . '/../vendor/autoload.php';

// AJAX endpoint: runs the demo of a single pattern and returns the captured output
if (isset($_POST['action']) && $_POST['action'] === 'run_demo') {
    header('Content-Type: application/json');

    try {
        $pattern = $_POST['pattern'] ?? '';

        if (!is_string($pattern) || $pattern === '') {
            throw new InvalidArgumentException('Missing pattern key');
        }

        require_once __DIR__ . '/../examples/DemoRunner.php';

        $output = (new DemoRunner())->runPatternDemo($pattern);

        if ($output === null) {
            http_response_code(400);
            $payload = ['success' => false, 'error' => "Unknown pattern: {$pattern}"];
        } else {
            $payload = ['success' => true, 'pattern' => $pattern, 'output' => $output];
        }
    } catch (Throwable $e) {
        http_response_code(500);
        $payload = ['success' => false, 'error' => $e->getMessage()];
    }

    $json = json_encode($payload, JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        $json = '{"success":false,"error":"Failed to encode response"}';
    }

    echo $json;

    exit;
}

/**
 * Pattern catalogue used to render the cards.
 *
 * @var array<array{title: string, count: string, items: array<array{0: string, 1: string, 2: string, 3: string}>}> $categories
 */
$categories = [
    [
        'title' => '📦 Creational Patterns',
        'count' => '5 patterns - object creation',
        'items' => [
            ['singleton', '🔒', 'Singleton', 'Ensures a single instance of a class. Used for DB connections, loggers, caches.'],
            ['factory', '🏭', 'Factory', 'Creates objects without specifying their concrete classes. Makes adding new product types easy.'],
            ['builder', '🏗️', 'Builder', 'Step-by-step construction of complex objects. Useful for orders with many parameters.'],
            ['prototype', '📋', 'Prototype', 'Creating objects by cloning. Efficient for creating similar objects.'],
            ['abstract_factory', '🏢', 'Abstract Factory', 'Creating families of related objects. Used for different payment systems.'],
        ],
    ],
    [
        'title' => '🏗️ Structural Patterns',
        'count' => '7 patterns - object composition',
        'items' => [
            ['adapter', '🔌', 'Adapter', 'Adapting interfaces to work together. Allows using incompatible classes.'],
            ['bridge', '🌉', 'Bridge', 'Separating abstraction from implementation. Notification types and channels evolve independently.'],
            ['composite', '🌳', 'Composite', 'Composing objects into tree structures. Used for menus, file systems.'],
            ['decorator', '🎨', 'Decorator', 'Adding functionality dynamically. Discounts, warranties, fast shipping for products.'],
            ['facade', '🏛️', 'Facade', 'Simplified interface to a complex subsystem. Hides the complexity of an online store.'],
            ['flyweight', '🪶', 'Flyweight', 'Saving memory by sharing common data. Efficient for product catalogs.'],
            ['proxy', '🛡️', 'Proxy', 'Controlling access to objects. Lazy loading, caching, logging.'],
        ],
    ],
    [
        'title' => '🎭 Behavioral Patterns',
        'count' => '11 patterns - object interaction',
        'items' => [
            ['observer', '👁️', 'Observer', 'Notifications about state changes. Order emails, inventory updates.'],
            ['strategy', '⚡', 'Strategy', 'Selecting an algorithm at runtime. Various pricing strategies.'],
            ['command', '📝', 'Command', 'Encapsulating requests as objects. Order system with undo support.'],
            ['state', '🔄', 'State', 'Changing behavior depending on state. Order lifecycle.'],
            ['template_method', '📐', 'Template Method', 'Defining the skeleton of an algorithm. Report generation in different formats.'],
            ['chain_of_responsibility', '⛓️', 'Chain of Responsibility', 'Passing requests along a chain of handlers. User data validation.'],
            ['iterator', '🔍', 'Iterator', 'Sequential access to collection elements. Different ways to traverse the catalog.'],
            ['mediator', '🤝', 'Mediator', 'Centralized object interaction. Chat system with moderators.'],
            ['memento', '💾', 'Memento', 'Saving and restoring state. Order change history.'],
            ['visitor', '👤', 'Visitor', 'Adding operations without changing classes. Generating various reports.'],
            ['interpreter', '🔤', 'Interpreter', 'Interpreting expressions in a simple language. A search query DSL for the product catalog.'],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Design Patterns Demo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .patterns-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .pattern-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .pattern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .pattern-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .pattern-icon {
            font-size: 2rem;
            margin-right: 15px;
        }

        .pattern-title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .pattern-description {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .demo-button {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .demo-button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .demo-button:disabled {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }

        .demo-button.loading::before {
            content: '';
            display: inline-block;
            width: 12px;
            height: 12px;
            margin-right: 8px;
            vertical-align: middle;
            border: 2px solid rgba(255,255,255,0.35);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .card-output {
            display: none;
            margin-top: 15px;
            background: #1e1e2e;
            border-radius: 10px;
            overflow: hidden;
        }

        .card-output.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .output-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: #2b2b3c;
            color: #a6adc8;
            font-size: 0.75rem;
        }

        .clear-output {
            background: transparent;
            border: none;
            color: #a6adc8;
            cursor: pointer;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .clear-output:hover {
            color: white;
            background: rgba(255,255,255,0.12);
        }

        .output-body {
            margin: 0;
            padding: 12px;
            color: #c9d1d9;
            font-family: 'SF Mono', 'Courier New', monospace;
            font-size: 0.78rem;
            line-height: 1.5;
            white-space: pre-wrap;
            word-break: break-word;
            max-height: 280px;
            overflow-y: auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pattern-category {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            color: white;
        }

        .pattern-category h2 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .pattern-count {
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            opacity: 0.8;
        }

        .footer code {
            background: rgba(255,255,255,0.15);
            padding: 2px 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 PHP Design Patterns</h1>
            <p>All 23 Gang of Four patterns — press a button and watch the demo run</p>
        </div>

        <?php foreach ($categories as $category) { ?>
            <div class="pattern-category">
                <h2><?php echo $category['title']; ?></h2>
                <p class="pattern-count"><?php echo $category['count']; ?></p>
            </div>

            <div class="patterns-grid">
                <?php foreach ($category['items'] as [$key, $icon, $title, $description]) { ?>
                    <div class="pattern-card">
                        <div class="pattern-header">
                            <div class="pattern-icon"><?php echo $icon; ?></div>
                            <div class="pattern-title"><?php echo $title; ?></div>
                        </div>
                        <div class="pattern-description"><?php echo $description; ?></div>
                        <button class="demo-button" onclick="runDemo(this, '<?php echo $key; ?>', '<?php echo $title; ?>')">▶ Run demo</button>
                        <div class="card-output">
                            <div class="output-header">
                                <span class="output-label"><?php echo $title; ?> — output</span>
                                <button class="clear-output" onclick="clearDemo(this)" title="Clear output">✕ Clear</button>
                            </div>
                            <pre class="output-body"></pre>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="footer">
            <p>🚀 Prefer the terminal? Run the full demo: <code>php examples/DemoRunner.php</code></p>
            <p>📚 Full documentation in README.md</p>
        </div>
    </div>

    <script>
        async function runDemo(button, pattern, title) {
            const card = button.closest('.pattern-card');
            const output = card.querySelector('.card-output');
            const body = card.querySelector('.output-body');
            const label = card.querySelector('.output-label');

            button.disabled = true;
            button.classList.add('loading');
            button.textContent = 'Running…';
            output.classList.add('show');
            label.textContent = title + ' — running…';
            body.textContent = '';

            try {
                const formData = new FormData();
                formData.append('action', 'run_demo');
                formData.append('pattern', pattern);

                const response = await fetch('', { method: 'POST', body: formData });
                const result = await response.json();

                if (result.success) {
                    body.textContent = result.output || '(no output)';
                    label.textContent = title + ' — output';
                } else {
                    body.textContent = '⚠ ' + (result.error || 'Unknown error');
                    label.textContent = title + ' — error';
                }
            } catch (error) {
                body.textContent = '⚠ ' + error.message;
                label.textContent = title + ' — error';
            } finally {
                button.disabled = false;
                button.classList.remove('loading');
                button.textContent = '▶ Run demo';
            }
        }

        function clearDemo(button) {
            const card = button.closest('.pattern-card');
            card.querySelector('.card-output').classList.remove('show');
            card.querySelector('.output-body').textContent = '';
        }
    </script>
</body>
</html>
