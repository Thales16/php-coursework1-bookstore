<?php

$log_file = 'bookstore_log.txt';

$books = [
    [
        'title' => 'Dune',
        'author' => 'Frank Herbert',
        'genre' => 'Science Fiction',
        'price' => 39.99
    ],
    [
        'title' => 'The Lord of the Rings',
        'author' => 'J.R.R. Tolkien',
        'genre' => 'Fantasy',
        'price' => 55.50
    ],
    [
        'title' => 'The Road',
        'author' => 'Cormac McCarthy',
        'genre' => 'Post-Apocalyptic',
        'price' => 25.00
    ],
    [
        'title' => 'Foundation',
        'author' => 'Isaac Asimov',
        'genre' => 'Science Fiction',
        'price' => 45.00
    ]
];

function applyDiscounts(array &$books) {
    foreach ($books as &$book) {
        if ($book['genre'] === 'Science Fiction') {
            $book['price'] = round($book['price'] * 0.90, 2);
        }
    }
    unset($book);
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $genre = $_POST['genre'] ?? '';
    $price_input = $_POST['price'] ?? '';

    if (empty($title) || empty($author) || empty($genre) || !is_numeric($price_input) || $price_input <= 0) {
        $message = '<p style="color: red;">Error: All fields are required and price must be a positive number.</p>';
    } else {
        $price = (float)$price_input;
        
        $new_book = [
            'title' => $title,
            'author' => $author,
            'genre' => $genre,
            'price' => $price
        ];

        $books[] = $new_book;

    
        $timestamp = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN_IP';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN_UA';

        $log_line = sprintf(
            '[%s] IP: %s | UA: %s | Added book: "%s" (%s, %.2f)' . "\n",
            $timestamp,
            $ip_address,
            $user_agent,
            $new_book['title'],
            $new_book['genre'],
            $new_book['price']
        );

   
        file_put_contents($log_file, $log_line, FILE_APPEND | LOCK_EX);

        $message = '<p style="color: green;">Book **"' . htmlspecialchars($title) . '"** added successfully!</p>';
    }
}


applyDiscounts($books);


$total_price = 0.0;
foreach ($books as $book) {
    $total_price += $book['price'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Bookstore - Coursework 1</title>
    <style>
        body { font-family: sans-serif; margin: 20px; background-color: #f4f4f4;}
        .container { max-width: 800px; margin: auto; background-color: white; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
        .total-box { margin-top: 20px; padding: 10px; border: 3px solid #007bff; display: inline-block; background-color: #cce0ff; font-weight: bold; }
        .server-info { margin-top: 30px; padding: 10px; border: 1px solid #aaa; background-color: #fff8e1; }
        .discounted { color: darkgreen; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 98%; padding: 5px; margin-bottom: 10px; border: 1px solid #ddd; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Online Bookstore</h1>

        <?php echo $message; ?>

        <h2>Add New Book</h2>
        <form method="POST" action="index.php">
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" required><br>

            <label for="author">Author:</label><br>
            <input type="text" id="author" name="author" required><br>

            <label for="genre">Genre:</label><br>
            <input type="text" id="genre" name="genre" required><br>

            <label for="price">Original Price:</label><br>
            <input type="number" step="0.01" id="price" name="price" required min="0.01"><br>

            <button type="submit">Add Book</button>
        </form>

        <hr>

        <h2>Book Inventory</h2>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Price (USD)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['genre']); ?></td>
                        <td>
                            <?php
                            $price_formatted = number_format($book['price'], 2, '.', ',');
                            if ($book['genre'] === 'Science Fiction') {
                                echo '<span class="discounted">$' . $price_formatted . ' (10% OFF!)</span>';
                            } else {
                                echo '$' . $price_formatted;
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-box">
            Total price after discounts: $<?php echo number_format($total_price, 2, '.', ','); ?>
        </div>

        <hr>

        <div class="server-info">
            <h3>Request Metadata</h3>
            <ul>
                <li>**Request time:** <?php echo date('Y-m-d H:i:s'); ?></li>
                <li>**IP:** <?php echo $_SERVER['REMOTE_ADDR'] ?? 'N/A'; ?></li>
                <li>**User agent:** <?php echo $_SERVER['HTTP_USER_AGENT'] ?? 'N/A'; ?></li>
            </ul>
        </div>
    </div>
</body>
</html>