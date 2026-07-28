<?php
/**
 * Home Controller (Equipment Catalog)
 */
class HomeController extends Controller {
    private $equipmentModel;

    public function __construct() {
        // Load Equipment model
        $this->equipmentModel = $this->model('Equipment');
    }

    /**
     * Display equipment catalog home page
     */
    public function index() {
        // Sanitize GET array parameters
        $_GET = filter_input_array(INPUT_GET, FILTER_SANITIZE_SPECIAL_CHARS);

        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $category = isset($_GET['category']) ? trim($_GET['category']) : '';

        // Retrieve equipment listing matching filters
        $equipment = $this->equipmentModel->getEquipment($search, $category);
        
        // Get all unique categories for UI tabs
        $categories = $this->equipmentModel->getCategories();

        $data = [
            'title' => 'Equipment Rental Catalog',
            'active_tab' => 'home',
            'equipment' => $equipment,
            'categories' => $categories,
            'current_search' => $search,
            'current_category' => $category
        ];

        // Load the main view
        $this->view('home/index', $data);
    }

    /**
     * Display detailed item specs and booking widget
     */
    public function detail($id = null) {
        if ($id === null) {
            redirect('home');
        }

        // Retrieve the specific equipment details
        $item = $this->equipmentModel->getEquipmentById($id);

        if (!$item) {
            flash('item_error', 'The requested equipment was not found.', 'alert alert-danger');
            redirect('home');
        }

        $stats = $this->equipmentModel->getEquipmentItemStats($id);

        $data = [
            'title' => $item['name'],
            'active_tab' => 'home',
            'item' => $item,
            'stats' => $stats
        ];

        // Load the detail view
        $this->view('equipment/detail', $data);
    }
}
