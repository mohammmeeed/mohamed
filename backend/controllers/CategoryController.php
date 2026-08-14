<?php
class CategoryController
{
    public static function index(): void
    {
        if (isset($_GET['all']) && $_GET['all'] === 'true') {
            Response::success(Category::all());
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';

        $categories = Category::paginate($page, $limit, $search);
        $total = Category::count($search);
        Response::paginated($categories, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $category = Category::find($id);
        if (!$category) Response::notFound('Category not found');
        Response::success($category);
    }

    public static function store(): void
    {
        $data = Validator::body();
        if (isset($_FILES['image'])) {
            $data['image'] = Upload::image($_FILES['image'], 'categories');
        }
        $data = array_merge($_POST, $data);

        $validator = Validator::make($data)
            ->required('name')
            ->unique('name', 'categories');
        $validator->validate();

        $id = Category::create($data);
        ActivityLog::log('create', 'categories', 'Created category: ' . $data['name']);
        Response::created(Category::find($id), 'Category created successfully');
    }

    public static function update(int $id): void
    {
        $category = Category::find($id);
        if (!$category) Response::notFound('Category not found');

        $data = Validator::body();
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            Upload::delete($category['image']);
            $data['image'] = Upload::image($_FILES['image'], 'categories');
        }
        $data = array_merge($_POST, $data);

        $validator = Validator::make($data);
        if (isset($data['name'])) $validator->unique('name', 'categories', 'name', $id);
        $validator->validate();

        Category::update($id, $data);
        ActivityLog::log('update', 'categories', 'Updated category: ' . ($data['name'] ?? $category['name']));
        Response::success(Category::find($id), 'Category updated successfully');
    }

    public static function destroy(int $id): void
    {
        $category = Category::find($id);
        if (!$category) Response::notFound('Category not found');

        // Check if category has menu items
        if ($category['items_count'] > 0) {
            Response::error('Cannot delete category with existing menu items', 400);
        }

        Upload::delete($category['image']);
        Category::delete($id);
        ActivityLog::log('delete', 'categories', 'Deleted category: ' . $category['name']);
        Response::success(null, 'Category deleted successfully');
    }
}
