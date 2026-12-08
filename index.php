<?php

$pageTitle = "Hem | Dreams & Sparkles";

require_once("includes/header.php");

?>

<section class="hero">

    <div class="hero-content">

        <span class="sparkle" aria-hidden="true">✦ ✧ ✦</span>

        <p class="eyebrow">En plats för livets stora och små drömmar</p>

        <h1>Dream big, sparkle more.</h1>

        <p class="hero-text">
            Livet är till för att levas. En dröm i taget.
            Här samlar jag upplevelser, mål och äventyr
            som jag drömmer om att förverkliga.
        </p>

        <a href="bucketlist.php" class="btn">
            Upptäck min bucketlist
        </a>

    </div>

</section>

<section class="inspiration-section">

    <span class="section-label">Dreams to chase</span>

    <h2>Ett liv fyllt av magi</h2>

    <div class="inspiration-grid">

        <figure class="inspiration-card">
            <img src="images/horse.webp"
                alt="Ryttare på en vit häst längs stranden i solnedgången"
                loading="lazy"
                width="800"
                height="1067">
            <figcaption>Äventyr</figcaption>
        </figure>

        <figure class="inspiration-card">
            <img src="images/paris.webp"
                alt="Ett mysigt café i Paris med utsikt mot Eiffeltornet"
                loading="lazy"
                width="800"
                height="1067">
            <figcaption>Upptäckter</figcaption>
        </figure>

        <figure class="inspiration-card">
            <img src="images/champagne.webp"
                alt="Champagneglas på en solig terrass vid Medelhavet"
                loading="lazy"
                width="800"
                height="1067">
            <figcaption>Livets guldkant</figcaption>
        </figure>

    </div>

    <p class="inspiration-quote" lang="en">
        Life is a collection of beautiful moments.
    </p>

</section>

<section class="intro-section">

    <span class="section-label">Om projektet</span>

    <h2>Från dröm till verklighet</h2>

    <p>
        Dreams &amp; Sparkles är en webbplats skapad inom
        kursen Webbutveckling för WordPress vid Mittuniversitetet.
        Syftet med laborationen är att utveckla en dynamisk
        webbplats med HTML, CSS, objektorienterad PHP
        och databasanslutning.
    </p>

    <p>
        Webbplatsen fungerar som en personlig bucketlist där
        jag kan samla, prioritera och radera saker som jag
        vill uppleva under min livstid. Informationen lagras
        i en MariaDB-databas.
    </p>

</section>

<section class="reflection-section">

    <span class="section-label">Mina reflektioner</span>

    <h2>Att utveckla med PHP</h2>

    <p>
        Jag har tidigare arbetat med bland annat JavaScript,
        TypeScript och SQL. En skillnad mellan PHP och
        JavaScript i webbläsaren är att PHP körs på servern
        innan innehållet skickas till användaren.
    </p>

    <p>
        En fördel med PHP är att det är relativt enkelt
        att kombinera språket med HTML och att ansluta
        till en databas. Genom att använda objektorienterad
        programmering och separata filer blir koden
        också mer strukturerad och lättare att underhålla.
    </p>

    <p>
        En nackdel jämfört med TypeScript är att PHP
        inte erbjuder samma statiska typkontroll under
        utvecklingen. Det krävs också en servermiljö
        för att köra PHP-baserade webbsidor, vilket gör
        utvecklingsmiljön något mer komplicerad.
    </p>

    <p>
        Laborationen har gett mig en bättre förståelse
        för hur formulär, databaser och serverbaserad
        programmering samverkar i en webbapplikation.
    </p>

</section>

<?php require_once("includes/footer.php"); ?>