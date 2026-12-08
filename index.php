<?php
    $connect = new mysqli('localhost', 'root', '', 'atlas_drzew');
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atlas drzew</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Atlas drzew</h1>
    </header>
    <section id="all">
        <aside>
            <h3>Wybierz drzewo, aby przeczytać o nim informacje</h3>
            <section id="galeria">
                <img src="buk.jpg" alt="buk">
                <img src="lipa.jpg" alt="lipa">
                <img src="wierzba.jpg" alt="wierzba">
                <img src="brzoza.jpg" alt="brzoza">
                <img src="dab.jpg" alt="dab">
                <img src="kasztanowiec.jpg" alt="kasztanowiec">
                <img src="jarzebina.jpg" alt="jarzebina">
                <img src="klon.jpg" alt="klon">
                <img src="magnolia.jpg" alt="magnolia">
            </section>
            <?php
            
            ?>
            <script>
            
            </script>
            <div id="glowny"></div>
            <input type="text" placeholder="Wyszukaj drzewo...">
            <input type="button" value="Szukaj">
            <?php
            
            ?>
            <script>
            
            </script>
        </aside>
        <section id="right">
            <nav>
                <ul>
                    <li>
                        <a href="lisciaste.html">drzewa lisciaste</a>
                        <a href="iglaste.png">drzewa iglaste</a>
                        <a href="owocowe.png">drzewa owocowe</a>
                    </li>
                </ul>
            </nav>
        </section>
        <main>
            <p class="opis">Witamy w naszym "Atlasie drzew", miejscu stworzonym dla miłośników przyrody, badaczy i wszystkich, którzy chcą zgłębić tajemnice drzew. Drzewa, te majestatyczne i różnorodne elementy naszej planety, pełnią kluczową rolę w ekosystemach na całym świecie. Od pradawnych lasów deszczowych po miejskie parki, drzewa dostarczają nam nie tylko tlenu, ale także inspiracji, piękna i zrozumienia natury.</p>
        </main>
    </section>
    <footer>
        <p>Autor: 0000</p>
    </footer>
</body>
</html>