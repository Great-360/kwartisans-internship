<?php

$csvFile = __DIR__ . '/users-20260403-113904.csv';
$databaseFile = __DIR__ . '/../task3/database.sqlite';
$defaultDsn = 'sqlite:' . $databaseFile;
$dsn = getenv('DB_DSN') ?: $defaultDsn;
$dbUser = getenv('DB_USER') ?: null;
$dbPass = getenv('DB_PASS') ?: null;

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    createUsersTable($pdo);
    $importedRows = importCsvToUsers($pdo, $csvFile);

    echo "Imported $importedRows rows into the users table.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error: ' . $e->getMessage();
    exit(1);
}


function createUsersTable(PDO $pdo): void
{
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

    if ($driver === 'sqlite') {
        $sql = file_get_contents(__DIR__ . '/../task3/schema.sql');
        if ($sql === false) {
            throw new RuntimeException('Unable to read schema.sql');
        }
        $pdo->exec($sql);
        return;
    }

    if ($driver === 'mysql') {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS users (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE
            )'
        );
        return;
    }

    throw new RuntimeException('Unsupported PDO driver: ' . $driver);
}


function importCsvToUsers(PDO $pdo, string $csvFile): int
{
    if (!file_exists($csvFile)) {
        throw new RuntimeException('CSV file not found: ' . $csvFile);
    }

    $file = fopen($csvFile, 'r');
    if ($file === false) {
        throw new RuntimeException('Unable to open CSV file for reading.');
    }

    $insertSql = 'INSERT INTO users (id, name, email) VALUES (:id, :name, :email)';
    $statement = $pdo->prepare($insertSql);
    $imported = 0;

    $pdo->beginTransaction();
    try {
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < 3) {
                continue;
            }

            [$id, $name, $email] = array_map('trim', $row);
            if ($name === '' || $email === '') {
                continue;
            }

            try {
                $statement->execute([
                    ':id' => $id !== '' ? (int)$id : null,
                    ':name' => $name,
                    ':email' => $email,
                ]);
                $imported++;
            } catch (PDOException $inner) {
                // Skip duplicate or invalid rows.
                continue;
            }
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        fclose($file);
        throw $e;
    }

    fclose($file);
    return $imported;
}
