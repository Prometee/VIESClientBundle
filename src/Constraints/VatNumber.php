<?php

declare(strict_types=1);

namespace Prometee\VIESClientBundle\Constraints;

use Symfony\Component\Validator\Attribute\HasNamedArguments;
use Symfony\Component\Validator\Constraint;

#[\Attribute]
class VatNumber extends Constraint
{
    /** @var string */
    public const WRONG_FORMAT_ERROR = '500';

    /** @var string */
    public const WRONG_NUMBER_ERROR = '404';

    protected const ERROR_NAMES = [
        self::WRONG_FORMAT_ERROR => 'WRONG_FORMAT_ERROR',
        self::WRONG_NUMBER_ERROR => 'WRONG_NUMBER_ERROR',
    ];

    public string $message = 'prometee_vies_client.vat_number.invalid';

    /**
     * @param string[]|null $groups
     */
    #[HasNamedArguments]
    public function __construct(
        ?string $message = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct(null, $groups, $payload);

        $this->message = $message ?? $this->message;
    }
}
