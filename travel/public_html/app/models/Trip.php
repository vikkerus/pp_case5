<?php
namespace App\Models;

use PDO;

class Trip
{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function getAllWithUsers()
    {
        $stmt = $this->pdo->query("
            SELECT trips.*, users.username 
            FROM trips 
            JOIN users ON trips.user_id = users.id 
            ORDER BY trips.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByIdWithUser($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT trips.*, users.username 
            FROM trips 
            JOIN users ON trips.user_id = users.id 
            WHERE trips.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM trips WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUser($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $sql = "INSERT INTO trips (user_id, title, description, location, image_path, cost, rating_mobility, rating_safety, rating_crowded)
                VALUES (:user_id, :title, :description, :location, :image_path, :cost, :rating_mobility, :rating_safety, :rating_crowded)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':location' => $data['location'],
            ':image_path' => $data['image_path'],
            ':cost' => $data['cost'],
            ':rating_mobility' => $data['rating_mobility'],
            ':rating_safety' => $data['rating_safety'],
            ':rating_crowded' => $data['rating_crowded']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE trips SET 
                    title = :title,
                    description = :description,
                    location = :location,
                    image_path = :image_path,
                    cost = :cost,
                    rating_mobility = :rating_mobility,
                    rating_safety = :rating_safety,
                    rating_crowded = :rating_crowded
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM trips WHERE id = ?");
        return $stmt->execute([$id]);
    }
}