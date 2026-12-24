<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";
require __DIR__ . "/includes/validation.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);

$events = loadEvents();
$index = null;

foreach ($events as $key => $event) {
    if ($event["id"] === $id) {
        $index = $key;
        break;
    }
}

if ($id === false || $index === null) {
    http_response_code(404);
    exit("Event not found.");
}

$old = $events[$index];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $errors] = validateEventFields($_POST);

    if (!$errors) {
        $data["id"] = $id;

        // Keep the existing poster.
        $data["poster"] = $old["poster"] ?? null;

        $events[$index] = $data;

        if (saveEvents($events)) {
            redirect("events.php?msg=updated");
        }

        $errors[] = "Could not update the event.";
    }

    $old = array_merge($old, $data);
}

$pageTitle = "Edit event";
require __DIR__ . "/includes/header.php";
?>

<h2>Edit event</h2>

<?php if ($errors): ?>
<div class="errors">
    <strong>Please fix these problems:</strong>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form class="card" method="post"
      action="edit.php?id=<?= (int) $id ?>">

    <label>Title</label>
    <input name="title" value="<?= e($old["title"]) ?>" required>

    <label>Category</label>
    <select name="category" required>
        <?php foreach (["Workshop", "Talk", "Competition", "Social"] as $c): ?>
            <option value="<?= e($c) ?>"
                <?= $old["category"] === $c ? "selected" : "" ?>>
                <?= e($c) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date</label>
    <input type="date" name="date"
           value="<?= e($old["date"]) ?>" required>

    <label>Place</label>
    <input name="place" value="<?= e($old["place"]) ?>" required>

    <label>Seats</label>
    <input name="seats" value="<?= e((string) $old["seats"]) ?>" required>

    <label>Email</label>
    <input type="email" name="email"
           value="<?= e($old["email"]) ?>" required>

    <label>Description</label>
    <textarea name="description"><?= e($old["description"]) ?></textarea>

    <button type="submit">Update event</button>
    <a href="events.php">Cancel</a>
</form>

<?php require __DIR__ . "/includes/footer.php"; ?>
