class GalleryImage extends Model
{
    protected $table = "gallery_images"; // มั่นใจว่าชื่อตารางตรงกับใน DB
    protected $fillable = ['gallery_id', 'image_path', 'description'];

    // กำหนดว่าภาพนี้ "เป็นของ" Gallery (ใช้ดึงชื่อแกลลอรีมาแสดง)
    public function gallery() {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }
}