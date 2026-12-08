<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
        *{
            font-family: sans-serif;
        }
        .karta{
            border-radius: 25px;
            border: 3px #00000070 solid;
            padding: 10px;
            width: 120px;
            height: 170px;
            text-align: center;
            position: relative;
        }
        .karta h3{
            margin:0;
        }
        .karta h5{
            color: #00000050;
            position: absolute;
            bottom: 10px;
            right: 10px;
            margin: 0;
        }
    </style>
</head>
<body>
    <h1>Podaj pokemona</h1>
    <form method="post">
        <label for="Nazwa">Nazwa: </label><input type="text" name="nazwa"><br>
        <label for="Rzadkosc">Rzadkość: </label><input type="text" name="rzadkosc"> <br>
        <label for="Kolor">Kolor: </label><input type="color" name="kolor" value = "#ffc800">
        <input type="submit" value="Wyślij">
    </form>
</body>
</html>


<?php
    class Test{
        public const TYTUL = "Pokemony";

        public string $nazwa = "Pikachu";
        public string $rzadkosc = "Rare";
        public string $kolor = "#ffffff";

        // Na starcie
        public function __construct(string $nazwa, string $rzadkosc, string $kolor) {
            $this->nazwa = $nazwa;
            $this->rzadkosc = $rzadkosc;
            $this->kolor = $kolor;
            echo "<div class='karta' style='background-color: $kolor;'>";
        }

        // Na końcu
        public function __destruct() {
            echo "</div>";
        }

        // Pobierz informacje
        public function getInfo(): array {
            return [
                'nazwa' => $this->nazwa,
                'rzadkosc' => $this->rzadkosc
            ];
        }

        // Ustaw informacje
        public function setInfo(string $nazwa, string $rzadkosc): void{
            $this->nazwa = $nazwa;
            $this->rzadkosc = $rzadkosc;
        }
    }
    echo "<h2>". Test::TYTUL. "</h2>";
    if(isset($_POST["nazwa"])&&isset($_POST["rzadkosc"])&&isset($_POST["kolor"])){
        $kolor = $_POST["kolor"];
        $nazwa = $_POST["nazwa"];
        $rzadkosc = $_POST["rzadkosc"];
        $test = new Test($nazwa, $rzadkosc, $kolor);
        $info = $test->getInfo();
        echo "<h3>". $info['nazwa']. "</h3>";
        echo $info['rzadkosc']. "<br>";
        echo "<h5>". $kolor."</h5>";
    }

?>