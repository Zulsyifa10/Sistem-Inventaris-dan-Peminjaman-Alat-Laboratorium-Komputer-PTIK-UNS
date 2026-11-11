use App\Models\Category;

public function run(): void
{
    $names = ['Komputer', 'Jaringan', 'Peripheral', 'Proyektor', 'Kabel dan Konektor'];
    foreach ($names as $name) {
        Category::firstOrCreate(['name' => $name]);
    }
}