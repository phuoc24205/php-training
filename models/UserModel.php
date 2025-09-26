<?php

require_once 'BaseModel.php';

class UserModel extends BaseModel {


    protected function fetchAllFromStmt(mysqli_stmt $stmt) {
        $result = $stmt->get_result();
        if ($result === false) {
            return []; 
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    protected function fetchOneFromStmt(mysqli_stmt $stmt) {
        $rows = $this->fetchAllFromStmt($stmt);
        if (count($rows) > 0) return $rows[0];
        return null;
    }

    public function findUserById($id) {
        $sql = 'SELECT * FROM users WHERE id = ? LIMIT 1';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return null;

        // đảm bảo id là int
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $user = $this->fetchOneFromStmt($stmt);
        $stmt->close();

        return $user;
    }

    public function findUser($keyword) {
        $sql = 'SELECT * FROM users WHERE user_name LIKE ? OR user_email LIKE ?';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return [];

        $like = '%' . $keyword . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();

        $users = $this->fetchAllFromStmt($stmt);
        $stmt->close();

        return $users;
    }


    public function auth($userName, $password) {

        $md5Password = md5($password);
        $sql = 'SELECT * FROM users WHERE name = ? AND password = ? LIMIT 1';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return null;

        $stmt->bind_param('ss', $userName, $md5Password);
        $stmt->execute();

        $user = $this->fetchOneFromStmt($stmt);
        $stmt->close();

        return $user;

       
    }

    /**
     * Delete user by id
     */
    public function deleteUserById($id) {
        $sql = 'DELETE FROM users WHERE id = ?';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    /**
     * Update user
     * @param $input ['id','name','password']
     */
    public function updateUser($input) {
       
        $id = (int)$input['id'];
        $name = $input['name'];
        $passwordHash = md5($input['password']);

        $sql = 'UPDATE users SET name = ?, password = ? WHERE id = ?';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param('ssi', $name, $passwordHash, $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    /**
     * Insert user
     */
    public function insertUser($input) {
        $name = $input['name'];
        $passwordHash = md5($input['password']); // consider migrating to password_hash

        $sql = 'INSERT INTO users (name, password) VALUES (?, ?)';
        $stmt = self::$_connection->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param('ss', $name, $passwordHash);
        $ok = $stmt->execute();

        if ($ok) {
            $insertId = self::$_connection->insert_id;
        } else {
            $insertId = false;
        }

        $stmt->close();
        return $insertId;
    }

    /**
     * Search users
     * @param array $params
     */
    public function getUsers($params = []) {
        if (!empty($params['keyword'])) {
            $sql = 'SELECT * FROM users WHERE name LIKE ?';
            $stmt = self::$_connection->prepare($sql);
            if (!$stmt) return [];

            $like = '%' . $params['keyword'] . '%';
            $stmt->bind_param('s', $like);
            $stmt->execute();

            $users = $this->fetchAllFromStmt($stmt);
            $stmt->close();
        } else {
            $sql = 'SELECT * FROM users';
            $result = self::$_connection->query($sql);
            if ($result === false) return [];
            $users = $result->fetch_all(MYSQLI_ASSOC);
            $result->close();
        }

        return $users;
    }
}
