<?php
// index.php — Todo unificado en el mismo proceso y artefacto

class BlogApp {
    private PDO $db;

    public function __construct() {
        // Configuración para pruebas locales (puedes adaptarlo a tu configuración de base de datos)
        $this->db = new PDO('mysql:host=localhost;dbname=blog', 'user', 'pass', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }

    // UI: Renderiza HTML directo a la pantalla
    public function render($posts): void {
        foreach ($posts as $post) {
            echo "<h2>" . htmlspecialchars($post['title']) . "</h2>";
            echo "<p>" . htmlspecialchars($post['body']) . "</p>";
        }
    }

    // Lógica de negocio: Filtrar publicados
    public function getPublishedPosts(): array {
        $posts = $this->fetchFromDb();
        return array_filter($posts, fn($p) => $p['status'] === 'published');
    }

    // Acceso a datos: Leer
    private function fetchFromDb(): array {
        return $this->db->query('SELECT * FROM posts')->fetchAll(PDO::FETCH_ASSOC);
    }

    // [EJERCICIO]: Crear Post con validación integrada
    public function createPost(string $title, string $body): bool {
        // Validación monolítica acoplada
        if (empty(trim($title))) {
            throw new InvalidArgumentException("El título no puede estar vacío.");
        }
        if (strlen($title) > 100) {
            throw new InvalidArgumentException("El título debe tener menos de 100 caracteres.");
        }

        $stmt = $this->db->prepare('INSERT INTO posts (title, body, status) VALUES (:title, :body, :status)');
        return $stmt->execute([
            ':title' => $title,
            ':body' => $body,
            ':status' => 'published'
        ]);
    }

    // [EJERCICIO]: Eliminar Post
    public function deletePost(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}

// Uso del Monolito
$app = new BlogApp();
try {
    $app->createPost("Mi Primer Post Completo", "Este es el cuerpo del post agregado en el ejercicio.");
    $app->render($app->getPublishedPosts());
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}