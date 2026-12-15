<?php

$casos = [
    [
        'rol'      => 'admin',
        'hash'     => '$2y$10$Bgoj2QdQL5yaE2Kz4TbFHeFMbFkNaju88CiY4./7JGTrXOac39JFe',
        'correcta' => 'Admin1234*',
        'mala'     => 'otraClave999',
    ],
    [
        'rol'      => 'cliente',
        'hash'     => '$2y$10$CyE5yjMay59HUzCNTWl8aeVDU3gf0q2i2OfYIKMYQPaJ5JudszoPy',
        'correcta' => 'Cliente1234*',
        'mala'     => 'cliente123',
    ],
    [
        'rol'      => 'asesor',
        'hash'     => '$2y$10$j42tUyqNayrAwy2UOWc74.J9VMm8pjKAbINxu38TwjRQaarWehm8.',
        'correcta' => 'Asesor1234*',
        'mala'     => 'asesor123',
    ],
];

header('Content-Type: text/plain; charset=utf-8');

foreach ($casos as $caso) {
    $okValida = password_verify($caso['correcta'], $caso['hash']);
    $okRechaza = !password_verify($caso['mala'], $caso['hash']);

    echo "Rol: {$caso['rol']}" . PHP_EOL;
    echo "  - Clave correcta ('{$caso['correcta']}'): " . ($okValida ? 'PASA (true)' : 'FALLA (false)') . PHP_EOL;
    echo "  - Clave incorrecta ('{$caso['mala']}'): " . ($okRechaza ? 'PASA (rechazada)' : 'FALLA (aceptada por error)') . PHP_EOL;
    echo str_repeat('-', 50) . PHP_EOL;
}