<?php
/*
    ACTIVITAT 11 · Repas de l'examen
    ofertes.php: una pagina nova amb tres ofertes.

    EXERCICI 2.3 · Modularitzacio
    - Parteix de l'Activitat 6: config.php, header.php, footer.php i estils.css
      son els mateixos fitxers, no els he canviat per fer aquesta pagina.
    - No hi ha cap linia copiada de la capcalera ni del peu, nomes els dos require.
    - L'ordre es el de sempre: primer la configuracio i les dades, i al final l'HTML.
*/

// la configuracio amb require_once, aixi si algu la torna a incloure no passa res
require_once 'config.php';

// els tres productes inventats. cada producte es un array amb el nom i el preu
$ofertes = [
    ['nom' => 'Teclat mecanic',      'preu' => 39.95],
    ['nom' => 'Ratoli sense fils',   'preu' => 14.50],
    ['nom' => 'Monitor 24 polzades', 'preu' => 119.00],
];

// el titol s'ha de posar ABANS del require del header, si no el header no el veu
$titolPagina = 'Ofertes';
require 'header.php';
?>

        <h2>Ofertes de la setmana</h2>

        <!-- el foreach fa un li per cada producte -->
        <ul>
            <?php foreach ($ofertes as $oferta): ?>
                <!-- number_format posa sempre 2 decimals, amb la coma per als decimals -->
                <li><?= htmlspecialchars($oferta['nom']) ?>: <?= number_format($oferta['preu'], 2, ',', '.') ?> &euro;</li>
            <?php endforeach; ?>
        </ul>

<?php
// el peu tanca el main, el body i el html que ha obert el header
require 'footer.php';
