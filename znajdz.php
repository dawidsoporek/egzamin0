<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwiaty</title>
    <link rel="stylesheet" href="styl3.css">
</head>
<body>
    <section class="bs">
        <h1>Grupa Polskich Kwiaciarni</h1>
    </section>

    <section class="lewy">
        <h2>Menu</h2>
        <ol>
            <li><a href="index.html">Strona główna</a></li>
            <li><a href="https://www.kwiaty.pl/" target="blank">Rozpoznaj kwiaty</a></li>
            <li><a href="znajdz.php">Znajdź kwiaciarnie</a></li>
            <ul>
                <li>W Warszawie</li>
                <li>W Malborku</li>
                <li>W Poznaniu</li>
            </ul>
            </ol>
    </section>

    <section class="prawy">
        <h2>Znajdź kwiaciarnię</h2>
    <form target=$_POST>
        <label for="miasto">Podaj nazwę miasta</label>
        <input type="text" name="miasto" id="miasto">
        <input type="submit" value="SPRAWDŹ">
    </form>

    </section>

    <section class="bs">
        <p>Stronę opracował: 18</p>
    </section>
</body>
</html>