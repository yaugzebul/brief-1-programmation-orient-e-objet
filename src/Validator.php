<?php

class Validator
{
    private array $errors = [];

    public function validateResourceData(array $data): bool
    {
        $this->errors = [];
        $title = trim($data['title'] ?? '');
        $type = trim($data['type'] ?? '');
        $status = $data['status'] ?? '';
        $borrower = trim($data['borrower'] ?? '');

        if ($title === '') {
            $this->errors[] = 'Le titre est requis.';
        }

        if ($type === '') {
            $this->errors[] = 'Le type est requis.';
        }

        if (!in_array($status, ['disponible', 'emprunte'])) {
            $this->errors[] = 'Le statut est invalide.';
        }

        if ($status === 'emprunte' && $borrower === '') {
            $this->errors[] = 'L\'emprunteur est requis si la ressource est empruntée.';
        }

        return empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
