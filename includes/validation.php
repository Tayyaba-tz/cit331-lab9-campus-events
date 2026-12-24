<?php
declare(strict_types=1);

function validateEventFields(array $input): array
{
    $errors = [];

    $event = [
        "title" => trim((string) ($input["title"] ?? "")),
        "category" => trim((string) ($input["category"] ?? "")),
        "date" => trim((string) ($input["date"] ?? "")),
        "place" => trim((string) ($input["place"] ?? "")),
        "seats" => trim((string) ($input["seats"] ?? "")),
        "email" => trim((string) ($input["email"] ?? "")),
        "description" => trim((string) ($input["description"] ?? ""))
    ];

    if (mb_strlen($event["title"]) < 3 || mb_strlen($event["title"]) > 80) {
        $errors[] = "Title must be 3 to 80 characters long.";
    }

    $categories = ["Workshop", "Talk", "Competition", "Social"];

    if (!in_array($event["category"], $categories, true)) {
        $errors[] = "Choose a valid category.";
    }

    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $event["date"]);

    if (!$date || $date->format("Y-m-d") !== $event["date"]) {
        $errors[] = "Enter a valid date.";
    } elseif ($date < new DateTimeImmutable("today")) {
        $errors[] = "The date cannot be in the past.";
    }

    if ($event["place"] === "" || mb_strlen($event["place"]) > 60) {
        $errors[] = "Place is required (up to 60 characters).";
    }

    $seats = filter_var(
        $event["seats"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1, "max_range" => 500]]
    );

    if ($seats === false) {
        $errors[] = "Seats must be between 1 and 500.";
    }

    if (!filter_var($event["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (mb_strlen($event["description"]) > 300) {
        $errors[] = "Description must not exceed 300 characters.";
    }

    $event["seats"] = $seats === false ? 0 : $seats;

    return [$event, $errors];
}
