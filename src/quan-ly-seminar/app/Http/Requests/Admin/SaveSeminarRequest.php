<?php

namespace App\Http\Requests\Admin;

use App\Models\Seminar;
use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest kiểm tra tính hợp lệ của dữ liệu khi tạo mới hoặc cập nhật Seminar.
 */
class SaveSeminarRequest extends FormRequest
{
    /**
     * Xác nhận quyền gửi form (route đã được bảo vệ bằng middleware CheckRole:admin,organizer).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Khai báo tập luật kiểm tra (validation rules) cho các trường dữ liệu seminar.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        // Nếu đang cập nhật seminar có sẵn, không cho giảm sức chứa thấp hơn số người đã đăng ký chính thức
        $seminar = $this->route('seminar');
        $minCapacity = $seminar instanceof Seminar ? max(1, $seminar->activeRegistrations()->count()) : 1;

        return [
            'title' => 'required|string|max:200',                             // Tên seminar (bắt buộc, tối đa 200 ký tự)
            'category_id' => 'nullable|exists:categories,id',                 // ID chủ đề (phải tồn tại trong bảng categories)
            'speaker' => 'required|string|max:150',                           // Tên diễn giả (bắt buộc)
            'speaker_bio' => 'nullable|string|max:500',                       // Giới thiệu ngắn diễn giả
            'location' => 'required|string|max:150',                          // Địa điểm tổ chức (bắt buộc)
            'meeting_url' => 'nullable|url:http,https|max:255',                          // Link họp trực tuyến (chỉ chấp nhận http/https)
            'description' => 'required|string',                               // Mô tả nội dung chi tiết
            'agenda' => 'nullable|string|max:5000',                           // Lịch trình từng khung giờ
            'starts_at' => 'required|date',                                   // Thời gian bắt đầu
            'ends_at' => 'required|date|after:starts_at',                     // Thời gian kết thúc (phải sau lúc bắt đầu)
            'register_until' => 'required|date|before_or_equal:ends_at',      // Hạn chót đăng ký (không vượt quá lúc kết thúc)
            'capacity' => "required|integer|min:{$minCapacity}|max:5000",     // Sức chứa tối đa (>= số lượng đã ĐK chính thức)
            'training_points' => 'nullable|integer|min:0|max:100',            // Điểm rèn luyện cộng thêm
            'target_cohort' => 'nullable|string|max:120',                     // Giới hạn đối tượng theo tiền tố MSSV/lớp
            'requires_approval' => 'nullable|boolean',                        // Bật/tắt chế độ chờ Ban tổ chức phê duyệt
            'status' => 'required|in:draft,open,cancelled',                   // Trạng thái: bản nháp / công bố / hủy
            'banner' => 'nullable|image|max:4096',                            // Ảnh bìa (tối đa 4 MB)
            'attachment' => 'nullable|file|mimes:pdf,ppt,pptx,doc,docx,xls,xlsx,zip,rar,txt|max:10240', // Tài liệu đính kèm (tối đa 10 MB)
            'remove_banner' => 'nullable|boolean',                            // Cờ xóa ảnh bìa cũ
            'remove_attachment' => 'nullable|boolean',                        // Cờ xóa tài liệu đính kèm cũ
        ];
    }

    /**
     * Thông báo lỗi bằng tiếng Việt thân thiện khi dữ liệu không hợp lệ.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên buổi seminar.',
            'title.max' => 'Tên buổi seminar không được vượt quá 200 ký tự.',
            'speaker.required' => 'Vui lòng nhập tên diễn giả.',
            'location.required' => 'Vui lòng nhập địa điểm tổ chức.',
            'meeting_url.url' => 'Liên kết họp trực tuyến không hợp lệ (cần bắt đầu bằng http:// hoặc https://).',
            'description.required' => 'Vui lòng nhập nội dung chi tiết.',
            'starts_at.required' => 'Vui lòng chọn thời gian bắt đầu.',
            'ends_at.required' => 'Vui lòng chọn thời gian kết thúc.',
            'ends_at.after' => 'Thời gian kết thúc phải sau thời gian bắt đầu.',
            'register_until.required' => 'Vui lòng chọn hạn chót đăng ký.',
            'register_until.before_or_equal' => 'Hạn chót đăng ký phải trước hoặc bằng thời gian kết thúc.',
            'capacity.required' => 'Vui lòng nhập số lượng chỗ tối đa.',
            'capacity.min' => 'Số lượng chỗ tối đa phải từ :min trở lên.',
            'capacity.max' => 'Số lượng chỗ tối đa không được vượt quá 5000.',
            'banner.image' => 'Ảnh bìa phải là tệp hình ảnh hợp lệ.',
            'banner.max' => 'Ảnh bìa không được vượt quá 4 MB.',
            'attachment.mimes' => 'Tài liệu đính kèm chỉ hỗ trợ các định dạng: PDF, PPT, PPTX, DOC, DOCX, XLS, XLSX, ZIP, RAR, TXT.',
            'attachment.max' => 'Tài liệu đính kèm không được vượt quá 10 MB.',
        ];
    }
}
