<?php

// Controlador para manejar todas las operaciones de las categorías de todos
class categoryController extends Controller {
    
    // Título específico para este controlador
    protected $title = 'Lista de Categorías';
    
    /**
     * Página principal - mostrar todas las categorías
     */
    function index() {
        // Obtener todas las tareas categorías
        $categories = categoryModel::getAll();
        
        // Datos para la vista
        $data = [
            'categories' => $categories,
            'page_title' => 'Mi Lista de Categorías'
        ];
        
        // Renderizar vista directamente sin pasar por to_Object
        View::render('categorylist', $data);
    }
    
    /**
     * Mostrar formulario para agregar nueva categoría
     */
    function add() {
        $data = [
            'page_title' => 'Agregar Nueva Categoría'
        ];
        // Renderizar vista directamente sin pasar por to_Object
        View::render('addCategory', $data);
    }
    
    /**
     * Mostrar formulario para editar categoría existente
     */
    function edit() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('todo', 'ID de tarea inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        $category = categoryModel::find($id);
        
        if (!$category) {
            $this->redirectWithMessage('category', 'Categoría no encontrada', 'danger');
            return;
        }
        
        $data = [
            'page_title' => 'Editar Categoría',
            'category' => $category
        ];
        
        View::render('editCategory', $data);
    }
    
    /**
     * Procesar formulario de nueva categoría
     */
    function store() {
        // Validar datos requeridos
        if (!$this->validatePost(['name'])) {
            $this->redirectWithMessage('category/add', 'Debe ingresar una categoría', 'warning');
            return;
        }
        
        // Preparar datos
        $categoryData = [
            'name' => trim($_POST['name']),
            'description' => trim($_POST['description'] ?? ''),
        ];
        
        // Crear tarea
        categoryModel::create($categoryData, false);
        
        // Redireccionar con mensaje de éxito
        $this->redirectWithMessage('category', 'Categoría agregada exitosamente', 'success');
    }
    
    /**
     * Procesar formulario de edición de categoría
     */
    function update() {
        if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
            $this->redirectWithMessage('todo', 'ID de categoría inválido', 'danger');
            return;
        }
        
        if (!$this->validatePost(['name'])) {
            $this->redirectWithMessage('category/edit?id=' . $_POST['id'], 'Debe ingresar una categoría', 'warning');
            return;
        }
        
        $id = $_POST['id'];
        
        // Verificar que la tarea existe
        $category = categoryModel::find($id);
        if (!$category) {
            $this->redirectWithMessage('category', 'Categoría no encontrada', 'danger');
            return;
        }
        
        // Preparar datos
        $categoryData = [
            'name' => trim($_POST['name']),
            'description' => trim($_POST['description'] ?? ''),
        ];
        
        // Actualizar tarea
        categoryModel::update($id, $categoryData);
        
        // Redireccionar con mensaje de éxito
        $this->redirectWithMessage('category', 'Categoría actualizada exitosamente', 'success');
    }
    
    /**
     * Eliminar una categoría
     */
    function delete() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            $this->redirectWithMessage('category', 'ID de categoría inválido', 'danger');
            return;
        }
        
        $id = $_GET['id'];
        
        // Verificar que la tarea existe
        $category = categoryModel::find($id);
        if (!$category) {
            $this->redirectWithMessage('category', 'Categoría no encontrada', 'danger');
            return;
        }
        
        // Eliminar tarea
        categoryModel::delete($id);
        
        $this->redirectWithMessage('category', 'Categoría eliminada exitosamente', 'info');
    }

    /**
     * Buscar categorías
     */
    function search() {
        $search = $_GET['q'] ?? '';
        
        if (empty($search)) {
            $this->redirectWithMessage('category', 'Debe ingresar un término de búsqueda', 'warning');
            return;
        }
        
        $categories = categoryModel::search($search);
        
        $data = [
            'categories' => $categories,
            'search_term' => $search,
            'page_title' => "Resultados para: {$search}"
        ];
        
        // Renderizar vista directamente sin pasar por to_Object
        View::render('categorylist', $data);
    }

}
?>
