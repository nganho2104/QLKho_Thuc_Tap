<?php

namespace Database\Factories;

use App\Models\NguyenLieu;
use App\Models\LoaiNguyenLieu;
use Illuminate\Database\Eloquent\Factories\Factory;

class NguyenLieuFactory extends Factory
{
    protected $model = NguyenLieu::class;

    public function definition(): array
    {
        $materials = [
            // Thực phẩm
            ['name' => 'Mì tôm Hảo Hảo', 'unit' => 'Gói', 'type' => 'Thực phẩm'],
            ['name' => 'Cơm cháy', 'unit' => 'Gói', 'type' => 'Thực phẩm'],
            ['name' => 'Bánh mì sandwich', 'unit' => 'Cái', 'type' => 'Thực phẩm'],
            ['name' => 'Bánh quy bơ', 'unit' => 'Gói', 'type' => 'Thực phẩm'],
            ['name' => 'Kẹo cao su', 'unit' => 'Gói', 'type' => 'Thực phẩm'],

            // Đồ uống
            ['name' => 'Coca Cola', 'unit' => 'Lon', 'type' => 'Đồ uống'],
            ['name' => 'Pepsi', 'unit' => 'Lon', 'type' => 'Đồ uống'],
            ['name' => 'Nước khoáng Lavie', 'unit' => 'Chai', 'type' => 'Đồ uống'],
            ['name' => 'Trà xanh C2', 'unit' => 'Chai', 'type' => 'Đồ uống'],
            ['name' => 'Sữa tươi Vinamilk', 'unit' => 'Hộp', 'type' => 'Đồ uống'],

            // Gia vị
            ['name' => 'Đường trắng', 'unit' => 'Kg', 'type' => 'Gia vị'],
            ['name' => 'Muối biển', 'unit' => 'Kg', 'type' => 'Gia vị'],
            ['name' => 'Bột ngọt', 'unit' => 'Gói', 'type' => 'Gia vị'],
            ['name' => 'Tiêu đen', 'unit' => 'Gói', 'type' => 'Gia vị'],
            ['name' => 'Nước mắm', 'unit' => 'Chai', 'type' => 'Gia vị'],

            // Thủy sản
            ['name' => 'Cá basa fillet', 'unit' => 'Kg', 'type' => 'Thủy sản'],
            ['name' => 'Tôm sú', 'unit' => 'Kg', 'type' => 'Thủy sản'],
            ['name' => 'Cá hồi', 'unit' => 'Kg', 'type' => 'Thủy sản'],
            ['name' => 'Mực ống', 'unit' => 'Kg', 'type' => 'Thủy sản'],
            ['name' => 'Bạch tuộc', 'unit' => 'Kg', 'type' => 'Thủy sản'],

            // Rau củ
            ['name' => 'Cà rốt', 'unit' => 'Kg', 'type' => 'Rau củ'],
            ['name' => 'Cà chua', 'unit' => 'Kg', 'type' => 'Rau củ'],
            ['name' => 'Khoai tây', 'unit' => 'Kg', 'type' => 'Rau củ'],
            ['name' => 'Ớt chuông', 'unit' => 'Kg', 'type' => 'Rau củ'],
            ['name' => 'Bông cải xanh', 'unit' => 'Kg', 'type' => 'Rau củ'],

            // Thịt gia súc
            ['name' => 'Thịt bò thăn', 'unit' => 'Kg', 'type' => 'Thịt gia súc'],
            ['name' => 'Thịt heo nạc', 'unit' => 'Kg', 'type' => 'Thịt gia súc'],
            ['name' => 'Thịt gà ta', 'unit' => 'Kg', 'type' => 'Thịt gia súc'],
            ['name' => 'Thịt cừu', 'unit' => 'Kg', 'type' => 'Thịt gia súc'],
            ['name' => 'Thịt vịt', 'unit' => 'Kg', 'type' => 'Thịt gia súc'],

            // Bánh kẹo
            ['name' => 'Kẹo dừa', 'unit' => 'Gói', 'type' => 'Bánh kẹo'],
            ['name' => 'Socola sữa', 'unit' => 'Thanh', 'type' => 'Bánh kẹo'],
            ['name' => 'Bánh quy chocolate', 'unit' => 'Gói', 'type' => 'Bánh kẹo'],
            ['name' => 'Kẹo gummy', 'unit' => 'Gói', 'type' => 'Bánh kẹo'],
            ['name' => 'Bánh xốp', 'unit' => 'Gói', 'type' => 'Bánh kẹo'],

            // Sữa và sản phẩm từ sữa
            ['name' => 'Sữa chua uống', 'unit' => 'Chai', 'type' => 'Sữa và sản phẩm từ sữa'],
            ['name' => 'Phô mai cheddar', 'unit' => 'Gói', 'type' => 'Sữa và sản phẩm từ sữa'],
            ['name' => 'Bơ lạt', 'unit' => 'Hộp', 'type' => 'Sữa và sản phẩm từ sữa'],
            ['name' => 'Sữa đặc có đường', 'unit' => 'Lon', 'type' => 'Sữa và sản phẩm từ sữa'],
            ['name' => 'Kem tươi', 'unit' => 'Hộp', 'type' => 'Sữa và sản phẩm từ sữa'],

            // Đồ khô
            ['name' => 'Mì spaghetti', 'unit' => 'Gói', 'type' => 'Đồ khô'],
            ['name' => 'Đậu xanh', 'unit' => 'Kg', 'type' => 'Đồ khô'],
            ['name' => 'Hạt điều', 'unit' => 'Kg', 'type' => 'Đồ khô'],
            ['name' => 'Nấm khô', 'unit' => 'Gói', 'type' => 'Đồ khô'],
            ['name' => 'Chà là khô', 'unit' => 'Gói', 'type' => 'Đồ khô'],

            // Trái cây tươi
            ['name' => 'Táo Granny Smith', 'unit' => 'Kg', 'type' => 'Trái cây tươi'],
            ['name' => 'Cam Valencia', 'unit' => 'Kg', 'type' => 'Trái cây tươi'],
            ['name' => 'Chuối Cavendish', 'unit' => 'Kg', 'type' => 'Trái cây tươi'],
            ['name' => 'Dưa hấu', 'unit' => 'Kg', 'type' => 'Trái cây tươi'],
            ['name' => 'Nho xanh', 'unit' => 'Kg', 'type' => 'Trái cây tươi'],

            // Gạo và ngũ cốc
            ['name' => 'Gạo Jasmine', 'unit' => 'Kg', 'type' => 'Gạo và ngũ cốc'],
            ['name' => 'Yến mạch', 'unit' => 'Kg', 'type' => 'Gạo và ngũ cốc'],
            ['name' => 'Bột mì đa dụng', 'unit' => 'Kg', 'type' => 'Gạo và ngũ cốc'],
            ['name' => 'Ngô ngọt', 'unit' => 'Kg', 'type' => 'Gạo và ngũ cốc'],
            ['name' => 'Lúa mì nguyên hạt', 'unit' => 'Kg', 'type' => 'Gạo và ngũ cốc'],

            // Hải sản
            ['name' => 'Cá ngừ đóng hộp', 'unit' => 'Lon', 'type' => 'Hải sản'],
            ['name' => 'Tôm khô', 'unit' => 'Kg', 'type' => 'Hải sản'],
            ['name' => 'Cá khô', 'unit' => 'Kg', 'type' => 'Hải sản'],
            ['name' => 'Mực khô', 'unit' => 'Kg', 'type' => 'Hải sản'],
            ['name' => 'Bạch tuộc khô', 'unit' => 'Kg', 'type' => 'Hải sản'],

            // Đồ uống có gas
            ['name' => '7 Up', 'unit' => 'Lon', 'type' => 'Đồ uống có gas'],
            ['name' => 'Mirinda', 'unit' => 'Lon', 'type' => 'Đồ uống có gas'],
            ['name' => 'Fanta', 'unit' => 'Lon', 'type' => 'Đồ uống có gas'],
            ['name' => 'Sprite', 'unit' => 'Lon', 'type' => 'Đồ uống có gas'],
            ['name' => 'Schweppes', 'unit' => 'Chai', 'type' => 'Đồ uống có gas'],
        ];

        $material = $this->faker->randomElement($materials);

        // Lấy loại nguyên liệu phù hợp
        $loaiNguyenLieu = LoaiNguyenLieu::where('Ten_Loai_Nguyen_Lieu', $material['type'])->first();
        if (!$loaiNguyenLieu) {
            $loaiNguyenLieu = LoaiNguyenLieu::factory()->create(['Ten_Loai_Nguyen_Lieu' => $material['type']]);
        }

        return [
            'Ten_Nguyen_Lieu' => $material['name'],
            'Mo_Ta' => $this->faker->sentence(),
            'Don_Vi_Tinh' => $material['unit'],
            'Barcode' => $this->faker->ean13(),
            'So_Luong_Ton' => $this->faker->numberBetween(0, 1000),
            'Ma_loai_nguyen_lieu' => $loaiNguyenLieu->Ma_Loai_Nguyen_Lieu,
        ];
    }
}