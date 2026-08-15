<?php
// log.php - simple audit logging & metrics

/**
 * logEvent - insert into audit_logs table
 *
 * @param PDO $pdo
 * @param int|null $user_id
 * @param string $event_type
 * @param string $message
 */
function logEvent(PDO $pdo, $user_id, string $event_type, string $message): void {
    prepareAndExecute($pdo, 'INSERT INTO audit_logs (user_id, event_type, message) VALUES (:uid, :et, :msg)', [
        ':uid' => $user_id,
        ':et' => $event_type,
        ':msg' => $message
    ]);
}

/**
 * incrementMetric - simple append to metrics.log (lightweight)
 *
 * @param string $metric_name
 */
function incrementMetric(string $metric_name): void {
    $line = date('c') . "\t" . $metric_name . PHP_EOL;
    file_put_contents(__DIR__ . '/metrics.log', $line, FILE_APPEND | LOCK_EX);
}
