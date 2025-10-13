<?php

namespace PatternsZone\Behavioral\ChainOfResponsibility;

/**
 * Chain of Responsibility Pattern - Validation Chain
 * 
 * Позволяет передавать запросы по цепочке обработчиков. Каждый обработчик
 * решает, обрабатывать ли запрос или передать его дальше по цепочке.
 */

// Интерфейс обработчика
interface ValidationHandler
{
    public function setNext(ValidationHandler $handler): ValidationHandler;
    public function handle(array $data): ValidationResult;
}

// Абстрактный базовый обработчик
abstract class BaseValidationHandler implements ValidationHandler
{
    private ?ValidationHandler $nextHandler = null;

    public function setNext(ValidationHandler $handler): ValidationHandler
    {
        $this->nextHandler = $handler;
        return $handler;
    }

    public function handle(array $data): ValidationResult
    {
        $result = $this->validate($data);
        
        if (!$result->isValid() || $this->nextHandler === null) {
            return $result;
        }
        
        return $this->nextHandler->handle($data);
    }

    abstract protected function validate(array $data): ValidationResult;
}

// Результат валидации
class ValidationResult
{
    private bool $isValid;
    private array $errors;
    private array $warnings;

    public function __construct(bool $isValid = true, array $errors = [], array $warnings = [])
    {
        $this->isValid = $isValid;
        $this->errors = $errors;
        $this->warnings = $warnings;
    }

    public function isValid(): bool
    {
        return $this->isValid;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getWarnings(): array
    {
        return $this->warnings;
    }

    public function addError(string $error): void
    {
        $this->errors[] = $error;
        $this->isValid = false;
    }

    public function addWarning(string $warning): void
    {
        $this->warnings[] = $warning;
    }

    public function merge(ValidationResult $other): void
    {
        $this->errors = array_merge($this->errors, $other->getErrors());
        $this->warnings = array_merge($this->warnings, $other->getWarnings());
        
        if (!$other->isValid()) {
            $this->isValid = false;
        }
    }
}

// Конкретные обработчики валидации
class RequiredFieldsValidationHandler extends BaseValidationHandler
{
    private array $requiredFields;

    public function __construct(array $requiredFields)
    {
        $this->requiredFields = $requiredFields;
    }

    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        foreach ($this->requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $result->addError("Field '{$field}' is required");
            }
        }
        
        return $result;
    }
}

class EmailValidationHandler extends BaseValidationHandler
{
    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['email'])) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $result->addError("Invalid email format");
            }
        }
        
        return $result;
    }
}

class PhoneValidationHandler extends BaseValidationHandler
{
    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['phone'])) {
            $phone = preg_replace('/[^0-9+]/', '', $data['phone']);
            if (strlen($phone) < 10) {
                $result->addError("Phone number must be at least 10 digits");
            }
        }
        
        return $result;
    }
}

class PasswordValidationHandler extends BaseValidationHandler
{
    private int $minLength;

    public function __construct(int $minLength = 8)
    {
        $this->minLength = $minLength;
    }

    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['password'])) {
            $password = $data['password'];
            
            if (strlen($password) < $this->minLength) {
                $result->addError("Password must be at least {$this->minLength} characters long");
            }
            
            if (!preg_match('/[A-Z]/', $password)) {
                $result->addError("Password must contain at least one uppercase letter");
            }
            
            if (!preg_match('/[a-z]/', $password)) {
                $result->addError("Password must contain at least one lowercase letter");
            }
            
            if (!preg_match('/[0-9]/', $password)) {
                $result->addError("Password must contain at least one number");
            }
            
            if (!preg_match('/[^A-Za-z0-9]/', $password)) {
                $result->addWarning("Password should contain at least one special character");
            }
        }
        
        return $result;
    }
}

class AgeValidationHandler extends BaseValidationHandler
{
    private int $minAge;
    private int $maxAge;

    public function __construct(int $minAge = 13, int $maxAge = 120)
    {
        $this->minAge = $minAge;
        $this->maxAge = $maxAge;
    }

    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['age'])) {
            $age = (int)$data['age'];
            
            if ($age < $this->minAge) {
                $result->addError("Age must be at least {$this->minAge} years");
            }
            
            if ($age > $this->maxAge) {
                $result->addError("Age must be at most {$this->maxAge} years");
            }
        }
        
        return $result;
    }
}

class CreditCardValidationHandler extends BaseValidationHandler
{
    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['credit_card'])) {
            $cardNumber = preg_replace('/[^0-9]/', '', $data['credit_card']);
            
            if (strlen($cardNumber) < 13 || strlen($cardNumber) > 19) {
                $result->addError("Invalid credit card number length");
            }
            
            if (!$this->luhnCheck($cardNumber)) {
                $result->addError("Invalid credit card number");
            }
        }
        
        return $result;
    }

    private function luhnCheck(string $number): bool
    {
        $sum = 0;
        $alternate = false;
        
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int)$number[$i];
            
            if ($alternate) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit = ($digit % 10) + 1;
                }
            }
            
            $sum += $digit;
            $alternate = !$alternate;
        }
        
        return ($sum % 10) === 0;
    }
}

class AddressValidationHandler extends BaseValidationHandler
{
    protected function validate(array $data): ValidationResult
    {
        $result = new ValidationResult();
        
        if (isset($data['address'])) {
            $address = $data['address'];
            
            if (strlen($address) < 10) {
                $result->addError("Address must be at least 10 characters long");
            }
            
            if (!preg_match('/\d/', $address)) {
                $result->addWarning("Address should contain a house number");
            }
        }
        
        return $result;
    }
}

// Построитель цепочки валидации
class ValidationChainBuilder
{
    private ?ValidationHandler $firstHandler = null;
    private ?ValidationHandler $lastHandler = null;

    public function addRequiredFields(array $fields): self
    {
        $handler = new RequiredFieldsValidationHandler($fields);
        return $this->addHandler($handler);
    }

    public function addEmailValidation(): self
    {
        $handler = new EmailValidationHandler();
        return $this->addHandler($handler);
    }

    public function addPhoneValidation(): self
    {
        $handler = new PhoneValidationHandler();
        return $this->addHandler($handler);
    }

    public function addPasswordValidation(int $minLength = 8): self
    {
        $handler = new PasswordValidationHandler($minLength);
        return $this->addHandler($handler);
    }

    public function addAgeValidation(int $minAge = 13, int $maxAge = 120): self
    {
        $handler = new AgeValidationHandler($minAge, $maxAge);
        return $this->addHandler($handler);
    }

    public function addCreditCardValidation(): self
    {
        $handler = new CreditCardValidationHandler();
        return $this->addHandler($handler);
    }

    public function addAddressValidation(): self
    {
        $handler = new AddressValidationHandler();
        return $this->addHandler($handler);
    }

    private function addHandler(ValidationHandler $handler): self
    {
        if ($this->firstHandler === null) {
            $this->firstHandler = $handler;
            $this->lastHandler = $handler;
        } else {
            $this->lastHandler->setNext($handler);
            $this->lastHandler = $handler;
        }
        
        return $this;
    }

    public function build(): ValidationHandler
    {
        if ($this->firstHandler === null) {
            throw new \Exception("No validation handlers added to chain");
        }
        
        return $this->firstHandler;
    }
}

// Фабрика для создания стандартных цепочек валидации
class ValidationChainFactory
{
    public static function createUserRegistrationChain(): ValidationHandler
    {
        return (new ValidationChainBuilder())
            ->addRequiredFields(['name', 'email', 'password', 'age'])
            ->addEmailValidation()
            ->addPasswordValidation()
            ->addAgeValidation()
            ->build();
    }

    public static function createOrderValidationChain(): ValidationHandler
    {
        return (new ValidationChainBuilder())
            ->addRequiredFields(['customer_name', 'email', 'phone', 'address'])
            ->addEmailValidation()
            ->addPhoneValidation()
            ->addAddressValidation()
            ->build();
    }

    public static function createPaymentValidationChain(): ValidationHandler
    {
        return (new ValidationChainBuilder())
            ->addRequiredFields(['credit_card', 'cvv', 'expiry_date'])
            ->addCreditCardValidation()
            ->build();
    }
}

// Демонстрационный класс
class ValidationDemo
{
    public function demonstrateValidation(): void
    {
        echo "=== ДЕМОНСТРАЦИЯ ЦЕПОЧКИ ОТВЕТСТВЕННОСТИ ===\n\n";

        // Тестовые данные
        $testData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'age' => 25,
            'phone' => '+1234567890',
            'address' => '123 Main Street, City, Country',
            'credit_card' => '4532015112830366'
        ];

        // Валидация регистрации пользователя
        echo "--- User Registration Validation ---\n";
        $userChain = ValidationChainFactory::createUserRegistrationChain();
        $userResult = $userChain->handle($testData);
        $this->displayResult($userResult);

        // Валидация заказа
        echo "\n--- Order Validation ---\n";
        $orderChain = ValidationChainFactory::createOrderValidationChain();
        $orderResult = $orderChain->handle($testData);
        $this->displayResult($orderResult);

        // Валидация платежа
        echo "\n--- Payment Validation ---\n";
        $paymentChain = ValidationChainFactory::createPaymentValidationChain();
        $paymentResult = $paymentChain->handle($testData);
        $this->displayResult($paymentResult);
    }

    private function displayResult(ValidationResult $result): void
    {
        if ($result->isValid()) {
            echo "✅ Validation passed\n";
        } else {
            echo "❌ Validation failed\n";
        }

        if (!empty($result->getErrors())) {
            echo "Errors:\n";
            foreach ($result->getErrors() as $error) {
                echo "  - {$error}\n";
            }
        }

        if (!empty($result->getWarnings())) {
            echo "Warnings:\n";
            foreach ($result->getWarnings() as $warning) {
                echo "  - {$warning}\n";
            }
        }
    }
}



