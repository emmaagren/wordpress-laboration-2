<?php

// Startar sessionen
session_start();

// Skapar en säkerhetstoken för CSRF-skydd
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once("classes/Bucketlist.class.php");

$bucketlist = new Bucketlist();

$pageTitle = "Min bucketlist | Dreams & Sparkles";

$error = "";

// Hanterar formulär
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Kontrollerar säkerhetstoken
    if (
        !isset($_POST["csrf_token"]) ||
        !is_string($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Ogiltig säkerhetstoken. Ladda om sidan och försök igen.");
    }

    // Lägger till en dröm
    if (isset($_POST["add"])) {

        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $priority = filter_var(
            $_POST["priority"] ?? "",
            FILTER_VALIDATE_INT
        );

        if (
            $priority !== false &&
            $bucketlist->addItem($name, $description, $priority)
        ) {

            header("Location: bucketlist.php?status=added");
            exit;
        } else {
            $error = "Kontrollera att alla fält är korrekt ifyllda.";
        }
    }

    // Raderar en dröm
    if (isset($_POST["delete"])) {

        $id = filter_var(
            $_POST["id"] ?? "",
            FILTER_VALIDATE_INT
        );

        if ($id !== false && $bucketlist->deleteItem($id)) {

            header("Location: bucketlist.php?status=deleted");
            exit;
        } else {
            $error = "Drömmen kunde inte raderas.";
        }
    }
}

// Hämtar alla sparade drömmar
$items = $bucketlist->getItems();

require_once("includes/header.php");

?>

<section class="page-intro">

    <span class="sparkle" aria-hidden="true">✦ ✧ ✦</span>

    <h1>Min bucketlist</h1>

    <p>Collect moments, not things.</p>

</section>

<section class="form-section">

    <span class="section-label">Dröm stort</span>

    <h2>Lägg till en ny dröm</h2>

    <p>Vad vill du uppleva, upptäcka eller förverkliga?</p>

    <?php if ($error !== ""): ?>
        <p class="message error" role="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (($_GET["status"] ?? "") === "added"): ?>
        <p class="message success" role="status">
            Din dröm har sparats!
        </p>
    <?php elseif (($_GET["status"] ?? "") === "deleted"): ?>
        <p class="message success" role="status">
            Din dröm har raderats!
        </p>
    <?php endif; ?>

    <form method="post" action="bucketlist.php" class="dream-form">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <div class="form-group">
            <label for="name">Vad drömmer du om?</label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Namn på din dröm..."
                maxlength="100"
                required>
        </div>

        <div class="form-group">
            <label for="description">Beskrivning</label>

            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Berätta mer om din dröm..."
                required></textarea>
        </div>

        <div class="form-group">
            <label for="priority">Prioritet</label>

            <select id="priority" name="priority" required>
                <option value="">Välj prioritet</option>
                <option value="1">Hög prioritet</option>
                <option value="2">Medelprioritet</option>
                <option value="3">Låg prioritet</option>
            </select>
        </div>

        <button type="submit" name="add" class="btn">
            <span aria-hidden="true">✦</span> Lägg till dröm
        </button>

    </form>

</section>

<section class="dreams-section">

    <span class="section-label">Make it happen</span>

    <h2>Mina drömmar</h2>

    <p class="dream-count">
        Antal sparade drömmar: <?= count($items) ?>
    </p>

    <?php if (empty($items)): ?>

        <div class="empty-state">
            <span class="sparkle" aria-hidden="true">✧</span>

            <h3>Alla stora äventyr börjar med en dröm</h3>

            <p>Din bucketlist är tom. Lägg till din första dröm!</p>
        </div>

    <?php else: ?>

        <div class="dream-grid">

            <?php foreach ($items as $item): ?>

                <?php
                $priority = (int) $item["priority"];

                $priorityText = match ($priority) {
                    1 => "Hög prioritet",
                    2 => "Medelprioritet",
                    3 => "Låg prioritet",
                    default => "Okänd prioritet"
                };
                ?>

                <article class="dream-card">

                    <span class="card-sparkle" aria-hidden="true">✦</span>

                    <span class="priority priority-<?= $priority ?>">
                        <?= $priorityText ?>
                    </span>

                    <h3><?= htmlspecialchars($item["name"]) ?></h3>

                    <p class="dream-description">
                        <?= nl2br(htmlspecialchars($item["description"])) ?>
                    </p>

                    <div class="card-footer">

                        <p class="dream-date">
                            Tillagd:
                            <?= date("Y-m-d", strtotime($item["created_at"])) ?>
                        </p>

                        <form method="post" action="bucketlist.php">

                            <input type="hidden" name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $item["id"] ?>">

                            <button
                                type="submit"
                                name="delete"
                                class="delete-btn"
                                onclick="return confirm('Vill du verkligen radera denna dröm?');">
                                Radera
                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require_once("includes/footer.php"); ?>