<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";
require __DIR__ . "/includes/validation.php";

$added = 0;
$skipped = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_FILES["csv"]) ||
        $_FILES["csv"]["error"] !== UPLOAD_ERR_OK
    ) {
        $errors[] = "Please select a valid CSV file.";
    } else {

        $file = $_FILES["csv"]["tmp_name"];
        $handle = fopen($file, "r");

        if ($handle === false) {
            $errors[] = "Could not open the CSV file.";
        } else {

            $events = loadEvents();

            // Read the CSV header.
            $header = fgetcsv($handle);

            $expected = [
                "title", "category", "date", "place",
                "seats", "email", "description"
            ];

            if ($header !== $expected) {
                $errors[] = "CSV header is incorrect.";
            } else {

                $rowNumber = 1;

                while (($row = fgetcsv($handle)) !== false) {
                    $rowNumber++;

                    if (count($row) !== 7) {
                        $skipped[] = "Row $rowNumber: Incorrect number of columns.";
                        continue;
                    }

                    $input = array_combine($expected, $row);

                    [$data, $validationErrors] =
                        validateEventFields($input);

                    if ($validationErrors) {
                        $skipped[] = "Row $rowNumber: " .
                            implode(" ", $validationErrors);
                        continue;
                    }

                    $data["id"] = nextId($events);
                    $data["poster"] = null;

                    $events[] = $data;
                    $added++;
                }

                if ($added > 0 && !saveEvents($events)) {
                    $errors[] = "Could not save imported events.";
                    $added = 0;
                }
            }

            fclose($handle);
        }
    }
}

$pageTitle = "Import CSV";
require __DIR__ . "/includes/header.php";
?>

<h2>Import events from CSV</h2>

<form class="card" method="post"
      action="import.php" enctype="multipart/form-data">

    <label for="csv">Select CSV file</label>
    <input type="file" id="csv" name="csv"
           accept=".csv,text/csv" required>

    <button type="submit">Import CSV</button>
</form>

<?php if ($errors): ?>
    <div class="errors">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST" && !$errors): ?>

    <div class="card">
        <h3>Import Results</h3>
        <p>Successfully imported: <?= $added ?></p>
        <p>Skipped rows: <?= count($skipped) ?></p>

        <?php if ($skipped): ?>
            <h4>Skipped Row Details</h4>
            <ul>
                <?php foreach ($skipped as $reason): ?>
                    <li><?= e($reason) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <a href="events.php">View events</a>
    </div>

<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
