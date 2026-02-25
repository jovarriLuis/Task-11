<?php

class Book {

    public string $title;
    public string $author;
    public int $year;
    public bool $isAvailable;

    public function __construct(string $title, string $author, int $year, bool $isAvailable = true) {
        $this->title       = $title;
        $this->author      = $author;
        $this->year        = $year;
        $this->isAvailable = $isAvailable;
    }

    public function borrowBook(): void {
        if ($this->isAvailable) {
            $this->isAvailable = false;
            echo " You have successfully borrowed \"" . $this->title . "\".<br>";
        } else {
            echo " Sorry, \"" . $this->title . "\" is currently not available.<br>";
        }
    }

    public function returnBook(): void {
        if (!$this->isAvailable) {
            $this->isAvailable = true;
            echo " \"" . $this->title . "\" has been returned successfully.<br>";
        } else {
            echo " \"" . $this->title . "\" was not borrowed in the first place.<br>";
        }
    }

    public function displayBookInfo(): void {
        $status = $this->isAvailable ? "Available" : "Not Available";

        echo "<pre>";
        echo " Title   : " . $this->title  . "\n";
        echo " Author  : " . $this->author . "\n";
        echo " Year    : " . $this->year   . "\n";
        echo " Status  : " . $status       . "\n";
        echo "</pre>";
    }
}

$book = new Book("Atomic Habits", "James Clear", 2018);

echo "<b>Display Book Info</b><br>";
$book->displayBookInfo();

echo "<b>Borrow the Book</b><br>";
$book->borrowBook();

echo "<br><b>Try Borrowing Again</b><br>";
$book->borrowBook();

echo "<br><b>Display Book Info After Borrowing</b><br>";
$book->displayBookInfo();

echo "<b>Return the Book</b><br>";
$book->returnBook();

echo "<br><b>Try Returning Again</b><br>";
$book->returnBook();

echo "<br><b>Display Book Info After Returning</b><br>";
$book->displayBookInfo();
