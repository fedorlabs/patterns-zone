<?php

declare(strict_types=1);

namespace PatternsZone\Behavioral\ChainOfResponsibility;

/**
 * Chain of Responsibility Pattern - Validation Chain.
 *
 * Allows passing requests along a chain of handlers. Each handler
 * decides whether to process the request or pass it along the chain.
 */

// Handler interface
interface ValidationHandler
{
    public function setNext(self $handler): self;

    public function handle(array $data): ValidationResult;
}

// Abstract base handler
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

// Validation result
class ValidationResult
{
    private bool $isValid;

    /** @var array<string> */
    private array $errors;

    /** @var array<string> */
    private array $warnings;

    /**
     * @param array<string> $errors
     * @param array<string> $warnings
     */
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

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @return array<string>
     */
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

    public function merge(self $other): void
    {
        $this->errors = array_merge($this->errors, $other->getErrors());
        $this->warnings = array_merge($this->warnings, $other->getWarnings());

        if (!$other->isValid()) {
            $this->isValid = false;
        }
    }
}

// Concrete validation handlers
class RequiredFieldsValidationHandler extends BaseValidationHandler
{
    /** @var array<string> */
    private array $requiredFields;

    /**
     * @param array<string> $requiredFields
     */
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
                $result->addError('Invalid email format');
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

        if (isset($data['phone']) && \is_scalar($data['phone'])) {
            $phone = preg_replace('/[^0-9+]/', '', (string) $data['phone']) ?? '';
            if (\strlen($phone) < 10) {
                $result->addError('Phone number must be at least 10 digits');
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

        if (isset($data['password']) && \is_string($data['password'])) {
            $password = $data['password'];

            if (\strlen($password) < $this->minLength) {
                $result->addError("Password must be at least {$this->minLength} characters long");
            }

            if (!preg_match('/[A-Z]/', $password)) {
                $result->addError('Password must contain at least one uppercase letter');
            }

            if (!preg_match('/[a-z]/', $password)) {
                $result->addError('Password must contain at least one lowercase letter');
            }

            if (!preg_match('/[0-9]/', $password)) {
                $result->addError('Password must contain at least one number');
            }

            if (!preg_match('/[^A-Za-z0-9]/', $password)) {
                $result->addWarning('Password should contain at least one special character');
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

        if (isset($data['age']) && is_numeric($data['age'])) {
            $age = (int) $data['age'];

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

        if (isset($data['credit_card']) && \is_scalar($data['credit_card'])) {
            $cardNumber = preg_replace('/[^0-9]/', '', (string) $data['credit_card']) ?? '';

            if (\strlen($cardNumber) < 13 || \strlen($cardNumber) > 19) {
                $result->addError('Invalid credit card number length');
            }

            if (!$this->luhnCheck($cardNumber)) {
                $result->addError('Invalid credit card number');
            }
        }

        return $result;
    }

    private function luhnCheck(string $number): bool
    {
        $sum = 0;
        $alternate = false;

        for ($i = \strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];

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

        if (isset($data['address']) && \is_string($data['address'])) {
            $address = $data['address'];

            if (\strlen($address) < 10) {
                $result->addError('Address must be at least 10 characters long');
            }

            if (!preg_match('/\d/', $address)) {
                $result->addWarning('Address should contain a house number');
            }
        }

        return $result;
    }
}

// Validation chain builder
class ValidationChainBuilder
{
    private ?ValidationHandler $firstHandler = null;

    private ?ValidationHandler $lastHandler = null;

    /**
     * @param array<string> $fields
     */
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

    public function build(): ValidationHandler
    {
        if ($this->firstHandler === null) {
            throw new \Exception('No validation handlers added to chain');
        }

        return $this->firstHandler;
    }

    private function addHandler(ValidationHandler $handler): self
    {
        $this->lastHandler?->setNext($handler);
        $this->firstHandler ??= $handler;
        $this->lastHandler = $handler;

        return $this;
    }
}

// Factory for standard validation chains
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

// Demo class
