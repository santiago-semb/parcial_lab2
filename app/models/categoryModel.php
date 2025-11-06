<?php

// Modelo para manejar las operaciones de la tabla categories
class categoryModel extends Model {
    
    // Nombre de la tabla en la base de datos
    protected $table = 'categories';
    
    // Campos que se pueden llenar masivamente
    protected $fillable = ['name', 'description'];
    
    /**
     * Obtener todas las categorías disponibles
     * @return array Array de tareas con datos procesados
     */
    public static function getAll() {
        $result = Db::query("SELECT * FROM categories");
        return $result->fetchAll();
    }

    /**
     * Obtener la cantidad de todos asociados a una categoría
     * @param int $id ID de la categoría
     * @return array Array de tareas con datos procesados
     */
    public static function getCount($id) {
        return Category::getTotalByCategory($id);
    }

    /**
     * Buscar categorías por texto
     * @param string $search Texto a buscar
     * @return array Array de categorías encontradas
     */
    public static function search($search) {
        $result = Db::query("
            SELECT * FROM categories 
            WHERE name LIKE ?
        ", ["%{$search}%"]);
        return $result->fetchAll();
    }

    /**
     * Incremento el contador de la categoría ingresada
     * @param int $id ID de la categoría
     */
    public static function incrementarContador($id) {
        Db::query("UPDATE categories SET total_todos = total_todos + 1 WHERE id = ?", [$id]);
    }

    /**
     * Decremento el contador de la categoría ingresada
     * @param int $id ID de la categoría
     */
    public static function decrementarContador($id) {
        // GREATEST(a, b) devuelve el mayor entre ambos valores.
        // Si total_todos - 1 es menor que 0, queda en 0 automáticamente.
        Db::query("UPDATE categories SET total_todos = GREATEST(total_todos - 1, 0) WHERE id = ?", [$id]);
    }
}
?>
