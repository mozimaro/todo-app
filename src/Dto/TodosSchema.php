<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class TodosSchema
{
    #[Assert\NotBlank(message: "Title is required")]
    #[Assert\Type(type: "string", message: "Title must be a string")]
    #[Assert\Length(
        max: 10,
        maxMessage: "Title cannot be longer than {{ limit }} characters"
    )]
    public ?string $title = null;
}
