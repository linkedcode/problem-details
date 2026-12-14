<?php

declare(strict_types=1);

namespace Linkedcode\Middleware\Problem;

/**
 * Error de un campo. Se serializa en dos formas a la vez: field/message, la
 * histórica de los paquetes linkedcode, y pointer/detail, la de Problem
 * Details (RFC 9457 §3), que es la que lee @linkedcode/form-wrapper para
 * pintar el error bajo el campo.
 */
final class ValidationError
{
    public function __construct(
        private readonly string $field,
        private readonly string $message,
    ) {}

    public function field(): string   { return $this->field; }
    public function message(): string { return $this->message; }

    /** @return array{field: string, message: string, pointer: string, detail: string} */
    public function toArray(): array
    {
        return [
            'field'   => $this->field,
            'message' => $this->message,
            'pointer' => self::pointerFor($this->field),
            'detail'  => $this->message,
        ];
    }

    /**
     * 'blocks.0.text' => '#/blocks/0/text' (JSON Pointer, RFC 6901, como
     * fragmento). Sin campo no hay pointer: el error es del formulario entero.
     */
    public static function pointerFor(string $field): string
    {
        if ($field === '') {
            return '';
        }

        $segments = array_map(
            static fn(string $s): string => str_replace(['~', '/'], ['~0', '~1'], $s),
            explode('.', $field),
        );

        return '#/' . implode('/', $segments);
    }
}
