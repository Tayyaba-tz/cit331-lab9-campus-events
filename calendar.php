<?php
declare(strict_types=1);

require __DIR__ . "/includes/functions.php";
require __DIR__ . "/includes/storage.php";

$events = loadEvents();
$today = new DateTimeImmutable("today");

// Keep only upcoming events.
$upcoming = array_filter(
    $events,
    fn(array $ev) => $ev["date"] >= $today->format("Y-m-d")
);

// Sort events by date.
usort(
    $upcoming,
    fn(array $a, array $b) => $a["date"] <=> $b["date"]
);

// Group events by month.
$groups = [];

foreach ($upcoming as $event) {
    $date = new DateTimeImmutable($event["date"]);
    $month = $date->format("F Y");

    $groups[$month][] = $event;
}

$pageTitle = "Events Calendar";
require __DIR__ . "/includes/header.php";
?>

<h2>Upcoming Events Calendar</h2>

<?php if (!$groups): ?>

    <p>No upcoming events are available.</p>

<?php else: ?>

    <?php foreach ($groups as $month => $monthEvents): ?>

        <section class="card">
            <h3><?= e($month) ?></h3>

            <?php foreach ($monthEvents as $event): ?>

                <article>
                    <h4><?= e($event["title"]) ?></h4>

                    <p>
                        <strong>Date:</strong>
                        <?= e(formatDate($event["date"])) ?>
                    </p>

                    <p>
                        <strong>Category:</strong>
                        <?= e($event["category"]) ?>
                    </p>

                    <p>
                        <strong>Place:</strong>
                        <?= e($event["place"]) ?>
                    </p>

                    <p><?= e($event["description"]) ?></p>

                    <?php if (!empty($event["poster"])): ?>
                        <img
                            class="thumb"
                            src="uploads/<?= e(basename((string) $event["poster"])) ?>"
                            alt="Poster of <?= e($event["title"]) ?>"
                        >
                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endforeach; ?>

<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>
