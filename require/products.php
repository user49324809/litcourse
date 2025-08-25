<?php
require_once 'connectdb.php';
//Получаем все курсы
function selectAllCourses() {
    $conn = openDbConnection();
    $query = "SELECT * FROM courses";
    $result = $conn->query($query);

    $courses = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
    }
    return $courses;
}
//Получаем курс по id
function getCourseById($course_id) {
    $conn = openDbConnection();
    $course_id = (int)$course_id;
    $query = "SELECT * FROM courses WHERE id = $course_id";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}
//Добавляем заказ
function addOrder($course_id, $quantity, $price, $user_id){
    $conn = openDbConnection();
    if (!$conn) {
        die("Ошибка соединения с БД");
    }
    $sql = "INSERT INTO orders (course_id, price, quantity, user_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die('Ошибка подготовки запроса: ' . $conn->error);
    }
    $stmt->bind_param("idii", $course_id, $price, $quantity, $user_id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return true;
    } else {
        $error = 'Ошибка при добавлении заказа: ' . $stmt->error;
        $stmt->close();
        $conn->close();
        return $error;
    }
}
//Добавляем комментарий
function addReview($name, $message, $theme, $created_at, $rating) {
    $conn = openDbConnection();
    $sql = "INSERT INTO reviews (name, message, theme, created_at, rating) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Ошибка подготовки запроса: " . $conn->error);
    }
    $stmt->bind_param("ssssi", $name, $message, $theme, $created_at, $rating);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return true;
    } else {
        $error = 'Ошибка при добавлении отзыва: ' . $stmt->error;
        $stmt->close();
        $conn->close();
        return $error;
    }
}
//Получение всех отзывов
function getAllReviews() {
    $conn = openDbConnection();
    $conn->set_charset("utf8mb4");
    $sql = "SELECT * FROM reviews ORDER BY created_at DESC";
    $result = $conn->query($sql);

    $reviews = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
    }

    $conn->close();
    return $reviews;
}
//Извлечение заказа
function selectAllOrdersWithCourse() {
    $conn = openDbConnection();
    $query = "SELECT o.id, o.quantity, o.price, o.created_at, c.title, c.author 
              FROM orders o 
              JOIN courses c ON o.course_id = c.id";
    $result = $conn->query($query);

    $orders = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    return $orders;
}
//Получение заказов пользователя
function getUserOrders($user_id) {
    $conn = openDbConnection();
    $sql = "SELECT o.id, o.course_id, o.price, o.quantity, o.created_at, c.title 
            FROM orders o
            JOIN courses c ON o.course_id = c.id
            WHERE o.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $orders;
}
//Удаление заказа пользователя
function deleteUserOrder($order_id, $user_id){
    $conn = openDbConnection();
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $success = $stmt->affected_rows > 0;
    $stmt->close();
    $conn->close();
    return $success;
}
//получение всех обращений 
   function addFeedback($name, $email, $theme, $message) {
        $conn = openDbConnection();

        $stmt = $conn->prepare("INSERT INTO feedback (name, email, theme, message) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            return $conn->error;
        }

        $stmt->bind_param("ssss", $name, $email, $theme, $message);
        if ($stmt->execute()) {
            return true;
        } else {
            return $stmt->error;
        }
    }
   