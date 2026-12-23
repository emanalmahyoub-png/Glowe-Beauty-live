<?php
include 'database.php';

$file = __DIR__ . '/makeup.html';

if (!file_exists($file)) {
    die("makeup.html not found!");
}

libxml_use_internal_errors(true);

$dom = new DOMDocument();
$dom->loadHTML(
    '<?xml encoding="UTF-8">' . file_get_contents($file)
);

$xpath = new DOMXPath($dom);

$categories = [
    'face', 'eyes', 'brows',
    'lips', 'tools', 'removers'
];

$check = $conn->prepare(
    "SELECT id FROM products
     WHERE category = 'makeup'
     AND (name = ? OR image = ?)
     LIMIT 1"
);

$update = $conn->prepare(
    "UPDATE products
     SET images = ?, subcategory = ?, image = ?
     WHERE id = ?"
);

$updated = 0;
$notFound = 0;

$cards = $xpath->query(
    "//*[contains(
        concat(' ', normalize-space(@class), ' '),
        ' product-card '
    )]"
);

foreach ($cards as $card) {

    $button = $xpath->query(
        ".//*[contains(
            concat(' ', normalize-space(@class), ' '),
            ' add-cart '
        )]",
        $card
    )->item(0);

    if (!$button) continue;

    $name = $button->getAttribute('data-name');

    $imageNodes = $xpath->query(
        ".//*[contains(
            concat(' ', normalize-space(@class), ' '),
            ' slider-container '
        )]//img",
        $card
    );

    $images = [];

    foreach ($imageNodes as $img) {
        $src = trim($img->getAttribute('src'));
        if ($src !== '') {
            $images[] = $src;
        }
    }

    if (!$name || empty($images)) continue;

    $classNames = explode(
        ' ',
        $card->getAttribute('class')
    );

    $subcategory = 'other';

    foreach ($categories as $category) {
        if (in_array($category, $classNames)) {
            $subcategory = $category;
            break;
        }
    }

    $firstImage = $images[0];

    $check->bind_param(
        "ss",
        $name,
        $firstImage
    );

    $check->execute();
    $check->bind_result($id);

    if ($check->fetch()) {

        $check->free_result();

        $imagesJson = json_encode(
            $images,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );

        $update->bind_param(
            "sssi",
            $imagesJson,
            $subcategory,
            $firstImage,
            $id
        );

        $update->execute();
        $updated++;

    } else {
        $check->free_result();
        $notFound++;
    }
}

echo "Updated products: " . $updated . "<br>";
echo "Products not matched: " . $notFound;

?>