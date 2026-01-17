<?php
require_once 'config.php';

// Sample student data
$students = [
    [
        'username' => 'etudiant1',
        'email' => 'etudiant1@university.edu',
        'password' => 'password123',
        'full_name' => 'Jean Dupont'
    ],
    [
        'username' => 'etudiant2', 
        'email' => 'etudiant2@university.edu',
        'password' => 'password123',
        'full_name' => 'Marie Martin'
    ],
    [
        'username' => 'etudiant3',
        'email' => 'etudiant3@university.edu', 
        'password' => 'password123',
        'full_name' => 'Pierre Bernard'
    ]
];

try {
    $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
    
    foreach ($students as $student) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, full_name) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE password_hash = ?, full_name = ?");
        
        $stmt->execute([
            $student['username'],
            $student['email'],
            $passwordHash,
            'STUDENT',
            $student['full_name'],
            $passwordHash,
            $student['full_name']
        ]);
        
        echo "Student added: " . htmlspecialchars($student['username']) . " - " . htmlspecialchars($student['full_name']) . "<br>";
    }
    
    echo "<br><strong>All students added successfully!</strong><br>";
    echo "Username: etudiant1, etudiant2, etudiant3<br>";
    echo "Password: password123<br>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
