<?php

// Clase helper para funcionalidades específicas de las categorías de los todos
class Category {
    
    /**
     * Obtener estadísticas de categorías
     * @param int $id ID de la categoría
     * @return array Array con estadísticas
     */
    public static function getTotalByCategory($id) {
        $result = Db::query("
            SELECT 
                COUNT(*) as total
            FROM todos
            WHERE id_category = ?
        ", [$id]);
        return $result->fetch();
    }

}
?>
