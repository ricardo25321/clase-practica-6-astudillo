<?php
function isRoomAvailable(PDO $pdo, int $roomId, string $newCheckIn, string $newCheckOut)
{
    $sql = "SELECT COUNT(*) as cnt FROM bookings
            WHERE room_id = ?
            AND NOT (check_out_date <= ? OR check_in_date >= ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$roomId, $newCheckIn, $newCheckOut]);

    $row = $stmt->fetch();
    return ($row['cnt'] == 0); 
}
