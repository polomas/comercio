<?php

/**
 * Función para recrear el tablero inicial de ajedrez
 * Returns an 8x8 array representing the initial chess board
 */
function recreateChessBoard() {
    $board = array_fill(0, 8, array_fill(0, 8, null));

    // Place pawns
    for ($i = 0; $i < 8; $i++) {
        $board[1][$i] = 'P'; // White pawns
        $board[6][$i] = 'p'; // Black pawns
    }

    // Place other pieces
    $pieces = ['R', 'N', 'B', 'Q', 'K', 'B', 'N', 'R'];
    for ($i = 0; $i < 8; $i++) {
        $board[0][$i] = $pieces[$i]; // White pieces
        $board[7][$i] = strtolower($pieces[$i]); // Black pieces
    }

    return $board;
}

/**
 * Función para mostrar el tablero de ajedrez en HTML
 */
function displayChessBoard($board) {
    echo '<table border="1" style="border-collapse: collapse;">';
    for ($row = 7; $row >= 0; $row--) { // Start from row 8 to 1
        echo '<tr>';
        for ($col = 0; $col < 8; $col++) {
            $color = ($row + $col) % 2 == 0 ? 'white' : 'gray';
            $piece = $board[$row][$col] ?? '';
            echo "<td style='width: 50px; height: 50px; background-color: $color; text-align: center;'>$piece</td>";
        }
        echo '</tr>';
    }
    echo '</table>';
}

// Ejemplo de uso
$board = recreateChessBoard();
displayChessBoard($board);

?>