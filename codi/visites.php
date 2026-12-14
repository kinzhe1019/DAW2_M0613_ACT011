<?php
// session_start() a la primera linia, abans de qualsevol sortida. sense aixo $_SESSION esta buit
session_start();
/*
    ACTIVITAT 11 · Repas de l'examen
    visites.php: apunta cada visita en un fitxer CSV i les ensenya totes en una taula.

    EXERCICI 5.3 · Fitxers i CSV
    - Cada vegada que s'obre la pagina s'afegeix una linia a visites.csv amb la data,
      l'hora i l'usuari de la sessio (o anonim si no n'hi ha cap).
    - El fitxer s'obre amb el mode 'a' (afegir al final). Amb 'w' s'esborraria cada
      vegada i sempre hi hauria una sola linia.
    - No hi poso fila de capcaleres: si obro la pagina cinc vegades el fitxer ha de
      tenir cinc linies, i amb les capcaleres en tindria sis.
    - Per veure un nom a la taula primer s'ha d'iniciar sessio al login de l'Activitat 10.
      Com que es el mateix servidor (localhost), la sessio es la mateixa.
*/

require_once 'config.php';

// 1. preparo les dades de la visita.
// el ?? posa 'anonim' si ningu ha iniciat sessio i 'usuari' no existeix
$usuari = $_SESSION['usuari'] ?? 'anonim';
$visita = [date('d/m/Y'), date('H:i:s'), $usuari];

// 2. afegeixo la linia al final del fitxer.
// els tres ultims parametres (separador, cometes i escape) son per l'avis Deprecated
// del PHP 8.5, igual que a l'activitat 10
$fitxer = fopen(FITXER_VISITES, 'a');
fputcsv($fitxer, $visita, ',', '"', '\\');
fclose($fitxer);

// 3. llegeixo totes les visites. va despres d'escriure, aixi tambe surt la d'ara.
// no cal mirar file_exists() perque el fitxer l'acabo de crear al pas 2
$visites = [];
$fitxer = fopen(FITXER_VISITES, 'r');

// fgetcsv() llegeix una linia cada vegada i torna false quan arriba al final
while (($fila = fgetcsv($fitxer, null, ',', '"', '\\')) !== false) {
    $visites[] = $fila;
}
fclose($fitxer);

// 4. a partir d'aqui l'HTML. el titol ABANS del require del header
$titolPagina = 'Visites';
require 'header.php';
?>

        <h2>Visites a la pagina</h2>

        <!-- count() diu quantes visites hi ha a l'array -->
        <p>Hi ha <strong><?= count($visites) ?></strong> visites.</p>

        <table>
            <tr>
                <th>Data</th>
                <th>Hora</th>
                <th>Usuari</th>
            </tr>
            <!-- una fila per visita. 0 es la data, 1 l'hora i 2 l'usuari, en l'ordre que les he desat -->
            <?php foreach ($visites as $visita): ?>
                <tr>
                    <td><?= htmlspecialchars($visita[0]) ?></td>
                    <td><?= htmlspecialchars($visita[1]) ?></td>
                    <td><?= htmlspecialchars($visita[2]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

<?php
// el peu tanca el main, el body i el html que ha obert el header
require 'footer.php';
