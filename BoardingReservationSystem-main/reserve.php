<?php
class Room {
    public $roomID, $roomType, $capacity, $pricePerMonth, $status;

    public function __construct($roomType, $capacity, $pricePerMonth, $status = 'available') {
        $this->roomType = $roomType;
        $this->capacity = $capacity;
        $this->pricePerMonth = $pricePerMonth;
        $this->status = $status;
    }

    public function addRoom($pdo) {
        $stmt = $pdo->prepare("INSERT INTO rooms (roomType, capacity, pricePerMonth, status) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$this->roomType, $this->capacity, $this->pricePerMonth, $this->status]);
    }

    public function updateRoomStatus($pdo, $roomID, $newStatus) {
        $stmt = $pdo->prepare("UPDATE rooms SET status = ? WHERE roomID = ?");
        return $stmt->execute([$newStatus, $roomID]);
    }

    public function calculatePrice($months) {
        return $this->pricePerMonth * $months;
    }

    // Example method, you'd add real availability check logic here
    public function checkAvailability($pdo, $roomID, $startDate, $endDate) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE roomID = ? AND (startDate <= ? AND endDate >= ?)");
        $stmt->execute([$roomID, $endDate, $startDate]);
        return $stmt->fetchColumn() == 0; // True if no overlapping reservations
    }

    public function viewRoomDetails($pdo, $roomID) {
        $stmt = $pdo->prepare("SELECT * FROM rooms WHERE roomID = ?");
        $stmt->execute([$roomID]);
        return $stmt->fetch();
    }
}

class Tenant {
    public $tenantID, $firstName, $lastName, $email, $contactNumber;

    public function __construct($firstName, $lastName, $email, $contactNumber) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->contactNumber = $contactNumber;
    }

    public function addTenant($pdo) {
        $stmt = $pdo->prepare("INSERT INTO tenants (firstName, lastName, email, contactNumber) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$this->firstName, $this->lastName, $this->email, $this->contactNumber]);
    }

    public function updateTenant($pdo, $tenantID, $data) {
        $stmt = $pdo->prepare("UPDATE tenants SET firstName = ?, lastName = ?, email = ?, contactNumber = ? WHERE tenantID = ?");
        return $stmt->execute([$data['firstName'], $data['lastName'], $data['email'], $data['contactNumber'], $tenantID]);
    }

    public function deleteTenant($pdo, $tenantID) {
        $stmt = $pdo->prepare("DELETE FROM tenants WHERE tenantID = ?");
        return $stmt->execute([$tenantID]);
    }
}

class Reservation {
    public $reservationID, $tenantID, $roomID, $staffID, $reservationDate, $startDate, $endDate;

    public function __construct($tenantID, $roomID, $staffID, $startDate, $endDate) {
        $this->tenantID = $tenantID;
        $this->roomID = $roomID;
        $this->staffID = $staffID;
        $this->reservationDate = date('Y-m-d');
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function addReservation($pdo) {
        $stmt = $pdo->prepare("INSERT INTO reservations (tenantID, roomID, staffID, reservationDate, startDate, endDate) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$this->tenantID, $this->roomID, $this->staffID, $this->reservationDate, $this->startDate, $this->endDate]);
    }

    public function updateReservation($pdo, $reservationID, $data) {
        $stmt = $pdo->prepare("UPDATE reservations SET startDate = ?, endDate = ? WHERE reservationID = ?");
        return $stmt->execute([$data['startDate'], $data['endDate'], $reservationID]);
    }

    public function cancelReservation($pdo, $reservationID) {
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE reservationID = ?");
        return $stmt->execute([$reservationID]);
    }

    public function viewReservationDetails($pdo, $reservationID) {
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE reservationID = ?");
        $stmt->execute([$reservationID]);
        return $stmt->fetch();
    }

    public function checkRoomAvailability($pdo, $roomID, $startDate, $endDate) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE roomID = ? AND (startDate <= ? AND endDate >= ?)");
        $stmt->execute([$roomID, $endDate, $startDate]);
        return $stmt->fetchColumn() == 0;
    }
}

class Staff {
    public $staffID, $firstName, $lastName, $contactNumber;

    public function __construct($firstName, $lastName, $contactNumber) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->contactNumber = $contactNumber;
    }

    public function acceptReservation($pdo, $reservationID) {
        // Could update reservation status or notify tenant — implement as needed
    }

    public function manageTenant($pdo, $tenantID, $data) {
        $stmt = $pdo->prepare("UPDATE tenants SET firstName = ?, lastName = ?, email = ?, contactNumber = ? WHERE tenantID = ?");
        return $stmt->execute([$data['firstName'], $data['lastName'], $data['email'], $data['contactNumber'], $tenantID]);
    }

    public function viewStaffProfile($pdo, $staffID) {
        $stmt = $pdo->prepare("SELECT * FROM staff WHERE staffID = ?");
        $stmt->execute([$staffID]);
        return $stmt->fetch();
    }

    public function updateStaff($pdo, $staffID, $data) {
        $stmt = $pdo->prepare("UPDATE staff SET firstName = ?, lastName = ?, contactNumber = ? WHERE staffID = ?");
        return $stmt->execute([$data['firstName'], $data['lastName'], $data['contactNumber'], $staffID]);
    }

    public function deleteStaff($pdo, $staffID) {
        $stmt = $pdo->prepare("DELETE FROM staff WHERE staffID = ?");
        return $stmt->execute([$staffID]);
    }
}

class Payment {
    public $paymentID, $reservationID, $staffID, $paymentDate, $amountPaid, $paymentMethod;

    public function __construct($reservationID, $staffID, $amountPaid, $paymentMethod) {
        $this->reservationID = $reservationID;
        $this->staffID = $staffID;
        $this->paymentDate = date('Y-m-d');
        $this->amountPaid = $amountPaid;
        $this->paymentMethod = $paymentMethod;
    }

    public function recordPayment($pdo) {
        $stmt = $pdo->prepare("INSERT INTO payments (reservationID, staffID, paymentDate, amountPaid, paymentMethod) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$this->reservationID, $this->staffID, $this->paymentDate, $this->amountPaid, $this->paymentMethod]);
    }

    public function updatePayment($pdo, $paymentID, $data) {
        $stmt = $pdo->prepare("UPDATE payments SET amountPaid = ?, paymentMethod = ? WHERE paymentID = ?");
        return $stmt->execute([$data['amountPaid'], $data['paymentMethod'], $paymentID]);
    }

    public function calculateBalance($pdo, $reservationID, $totalAmount) {
        $stmt = $pdo->prepare("SELECT SUM(amountPaid) FROM payments WHERE reservationID = ?");
        $stmt->execute([$reservationID]);
        $paid = $stmt->fetchColumn();
        return $totalAmount - ($paid ?? 0);
    }

    public function viewPaymentHistory($pdo, $reservationID) {
        $stmt = $pdo->prepare("SELECT * FROM payments WHERE reservationID = ?");
        $stmt->execute([$reservationID]);
        return $stmt->fetchAll();
    }
}
?>