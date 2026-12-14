<?php

require_once __DIR__ . "/../includes/config.php";

class Bucketlist
{

    // Egenskap för databasanslutningen.
    private mysqli $db;

    // Konstruktor.
    public function __construct()
    {
        $this->db = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASSWORD,
            DB_NAME,
            DB_PORT
        );

        if ($this->db->connect_error) {
            die("Databasanslutningen misslyckades.");
        }

        $this->db->set_charset("utf8mb4");
    }

    // Hämtar alla drömmar från databasen.
    public function getItems(): array
    {
        $sql = "SELECT * FROM bucketlist ORDER BY priority ASC, created_at DESC";
        $result = $this->db->query($sql);

        $items = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
        }

        return $items;
    }

    // Lägger till en ny dröm i databasen.
    public function addItem(string $name, string $description, int $priority): bool
    {

        // Tar bort onödiga mellanslag.
        $name = trim($name);
        $description = trim($description);

        // Validerar inmatningen.
        if (
            $name === "" ||
            $description === "" ||
            preg_match('/^.{1,100}$/us', $name) !== 1 ||
            $priority < 1 ||
            $priority > 3
        ) {
            return false;
        }

        // Förbereder SQL-frågan.
        $sql = "INSERT INTO bucketlist (name, description, priority)
    VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssi", $name, $description, $priority);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    // Raderar en dröm från databasen.
    public function deleteItem(int $id): bool
    {

        // Kontrollerar att ID är giltigt.
        if ($id < 1) {
            return false;
        }
        // Förbereder SQL-frågan.
        $sql = "DELETE FROM bucketlist WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        $result = $stmt->execute() && $stmt->affected_rows > 0;

        $stmt->close();

        return $result;
    }

    // Destruktor.
    public function __destruct()
    {
        $this->db->close();
    }
}
