# AGENTS.md

## Project Overview

CakePHP 2.x PHP application for real estate management (AlfaInmo). Manages properties, agencies, agents, owners, and applicants.

## Build/Lint/Test Commands

### Running Tests

```bash
# Run all tests
./lib/Cake/Console/cake test core AllTests --stderr --verbose

# Run tests for a specific model
./lib/Cake/Console/cake test app Model/Inmueble

# Run tests for a specific controller
./lib/Cake/Console/cake test app Controller/InmueblesController

# Run a single test method
./lib/Cake/Console/cake test app Model/Inmueble --filter testName
```

### Code Style (Linting)

```bash
# Check code style with PHP_CodeSniffer (CakePHP standard)
./vendors/bin/phpcs -p --extensions=php --standard=CakePHP ./app

# Fix code style issues automatically
./vendors/bin/phpcbf --standard=CakePHP app/Controller/InmueblesController.php
```

### Build Commands

```bash
php composer.phar install    # Install dependencies
phing build                   # Generate PEAR package
```

## Code Style Guidelines

### General

- **Indentation**: Tabs (not spaces) - see `.editorconfig`
- **Line endings**: LF (Unix style)
- **Final newline**: Required, no trailing whitespace

### Naming Conventions

| Type | Convention | Example |
|------|------------|---------|
| Classes | PascalCase | `InmueblesController`, `TipoMoneda` |
| Methods | camelCase | `beforeFilter`, `getAllAgentesAgencia` |
| Variables | camelCase/snake_case | `$user`, `$monedas` |
| Constants | UPPER_SNAKE_CASE | `DEFAULT_VALUE` |
| Database tables | snake_case plural | `inmuebles`, `tipo_moneda` |
| Models | Singular PascalCase | `Inmueble` |
| Controllers | Plural + Controller | `InmueblesController` |

### File Naming

- **Controllers**: `InmueblesController.php`
- **Models**: `Inmueble.php`
- **Views**: `app/View/Inmuebles/index.ctp`
- **Components**: `AlfaComponent.php`
- **Helpers**: `AppHelper.php`

### Imports and Class Loading

```php
App::uses('Controller', 'Controller');
App::uses('AppModel', 'Model');
App::import('Vendor', 'PHPMailer', array('file' => 'PHPMailer/src/PHPMailer.php'));
use PHPMailer\PHPMailer\PHPMailer;
```

### Controllers

```php
class InmueblesController extends AppController
{
    public $helpers = ['Html', 'Form', 'Paginator'];
    public $components = ['Session', 'Auth', 'Paginator'];
    public $uses = ['Inmueble', 'Imagen'];

    public function beforeFilter()
    {
        parent::beforeFilter();
    }

    public function index()
    {
        $this->paginate = ['limit' => 25, 'order' => ['Inmueble.created' => 'DESC']];
        $this->set('inmuebles', $this->paginate());
    }
}
```

### Models

```php
class Inmueble extends AppModel
{
    public $name = 'Inmueble';
    public $useTable = 'inmuebles';
    public $belongsTo = [
        'TipoInmueble' => ['foreignKey' => 'tipo_inmueble_id'],
        'Agencia' => ['foreignKey' => 'agencia_id']
    ];
    public $hasMany = [
        'Imagen' => ['className' => 'Imagen', 'order' => 'Imagen.orden ASC']
    ];
    public $actsAs = ['Containable'];

    public function beforeSave($options = [])
    {
        return true;
    }
}
```

### Views (.ctp files)

```php
<?php
$this->extend('/Common/view2top');
$this->set('title_for_layout', 'Page Title');
echo $this->Html->link('Link', ['action' => 'view', $id]);
echo $this->Form->create('Model');
echo $this->Form->input('field_name');
echo $this->Form->end('Submit');
?>

<div class="container">
    <?php foreach ($items as $item): ?>
        <p><?php echo h($item['Model']['field']); ?></p>
    <?php endforeach; ?>
</div>
```

### Error Handling

```php
$this->Session->setFlash('Message', 'default', ['class' => 'alert alert-success']);
throw new NotFoundException('Item not found');
throw new BadRequestException('Invalid request');
```

### Testing

```php
class InmuebleTest extends CakeTestCase
{
    public $fixtures = ['app.inmueble'];

    public function setUp()
    {
        parent::setUp();
        $this->Inmueble = ClassRegistry::init('Inmueble');
    }

    public function testValidation()
    {
        $result = $this->Inmueble->validates();
        $this->assertFalse($result);
    }
}
```

## Project Structure

```
app/
├── Config/          # Configuration files
├── Controller/      # Controllers and Components
├── Model/           # Models and Behaviors
├── View/            # Views (.ctp) and Helpers
├── Plugin/          # Plugins (TwitterBootstrap, DebugKit, etc.)
├── Vendor/          # Third-party libraries
├── webroot/         # Public assets
└── tmp/             # Cache and logs
lib/Cake/            # CakePHP framework core
vendors/             # Composer dependencies
```

## Plugins Used

- **TwitterBootstrap**: Bootstrap UI helpers
- **DebugKit**: Debugging toolbar
- **FilterHabtm**: HABTM filtering
- **Froala**: WYSIWYG editor
- **CSVView**: CSV export views

## Key Patterns

1. **MVC Architecture**: Strict separation of concerns
2. **Convention over Configuration**: Follow CakePHP naming conventions
3. **DRY**: Use AppController, AppModel, AppHelper for shared functionality
4. **Containable**: Use `$actsAs = ['Containable']` to optimize queries
5. **Session-based Auth**: User via `$this->Session->read('user')`

## Important Notes

- PHP version: >= 7.4.0, < 8.0.0
- PHPUnit version: ^3.7 (not compatible with PHPUnit 4+)
- Debug level: Set in `app/Config/core.php` (0=production, 1=dev, 2=full debug)
