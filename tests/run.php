<?php

require_once __DIR__ . '/../projet technique/backend/dao/GenreDAO.php';

function assertSameValue($expected, $actual, $message)
{
    if ($expected !== $actual) {
        throw new RuntimeException($message . '\nExpected: ' . var_export($expected, true)
            . '\nActual: ' . var_export($actual, true));
    }
}

$databasePath = tempnam(sys_get_temp_dir(), 'genre-tests-');
if ($databasePath === false) {
    throw new RuntimeException('Could not create a temporary database file.');
}

try {
    file_put_contents($databasePath, '[]');
    $dao = new GenreDAO($databasePath);

    assertSameValue([], $dao->getAll(), 'An empty database should return an empty genre list.');

    $firstGenre = $dao->add('Jazz');
    assertSameValue(1, $firstGenre->getId(), 'The first genre should receive ID 1.');
    assertSameValue('Jazz', $firstGenre->getName(), 'The new genre should keep its name.');
    assertSameValue(
        [['id' => 1, 'name' => 'Jazz']],
        $dao->getAll(),
        'Adding a genre should persist it in the JSON database.'
    );

    $secondGenre = $dao->add('Musique traditionnelle');
    assertSameValue(2, $secondGenre->getId(), 'A later genre should receive the next ID.');
    assertSameValue(
        [
            ['id' => 1, 'name' => 'Jazz'],
            ['id' => 2, 'name' => 'Musique traditionnelle'],
        ],
        $dao->getAll(),
        'Adding another genre should preserve previous entries and support accented names.'
    );

    echo "PASS: GenreDAO reads an empty database, persists genres, and assigns sequential IDs.\n";
} finally {
    if (file_exists($databasePath)) {
        unlink($databasePath);
    }
}
