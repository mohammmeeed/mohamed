<?php
class MenuController
{
    public static function index(): void
    {
        if (isset($_GET['all']) && $_GET['all'] === 'true') {
            Response::success(MenuItem::all());
            return;
        }

        $page = (int)($_GET['page'] ?? 1);
        $limit = min((int)($_GET['limit'] ?? DEFAULT_PAGE_SIZE), MAX_PAGE_SIZE);
        $search = $_GET['search'] ?? '';
        $categoryId = (int)($_GET['category_id'] ?? 0);
        $availability = $_GET['availability'] ?? '';

        $items = MenuItem::paginate($page, $limit, $search, $categoryId, $availability);
        $total = MenuItem::count($search, $categoryId, $availability);
        Response::paginated($items, $total, $page, $limit);
    }

    public static function show(int $id): void
    {
        $item = MenuItem::find($id);
        if (!$item) Response::notFound('Menu item not found');
        Response::success($item);
    }

    public static function store(): void
    {
        $data = Validator::body();
        if (isset($_FILES['image'])) {
            $data['image'] = Upload::image($_FILES['image'], 'menu');
        }
        $data = array_merge($_POST, $data);

        $validator = Validator::make($data)
            ->required('category_id')
            ->required('name')
            ->required('price')
            ->numeric('price')
            ->min('price', 0)
            ->numeric('preparation_time')
            ->in('availability', ['Available', 'Unavailable']);
        $validator->validate();

        // Verify category exists
        if (!Category::find((int)$data['category_id'])) {
            Response::notFound('Category not found');
        }

        $id = MenuItem::create($data);
        ActivityLog::log('create', 'menu', 'Created menu item: ' . $data['name']);
        Response::created(MenuItem::find($id), 'Menu item created successfully');
    }

    public static function update(int $id): void
    {
        $item = MenuItem::find($id);
        if (!$item) Response::notFound('Menu item not found');

        $data = Validator::body();
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            Upload::delete($item['image']);
            $data['image'] = Upload::image($_FILES['image'], 'menu');
        }
        $data = array_merge($_POST, $data);

        $validator = Validator::make($data);
        if (isset($data['price'])) $validator->numeric('price')->min('price', 0);
        if (isset($data['preparation_time'])) $validator->numeric('preparation_time');
        if (isset($data['availability'])) $validator->in('availability', ['Available', 'Unavailable']);
        $validator->validate();

        if (isset($data['category_id']) && !Category::find((int)$data['category_id'])) {
            Response::notFound('Category not found');
        }

        MenuItem::update($id, $data);
        ActivityLog::log('update', 'menu', 'Updated menu item: ' . ($data['name'] ?? $item['name']));
        Response::success(MenuItem::find($id), 'Menu item updated successfully');
    }

    public static function destroy(int $id): void
    {
        $item = MenuItem::find($id);
        if (!$item) Response::notFound('Menu item not found');

        Upload::delete($item['image']);
        MenuItem::delete($id);
        ActivityLog::log('delete', 'menu', 'Deleted menu item: ' . $item['name']);
        Response::success(null, 'Menu item deleted successfully');
    }
}
