<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class UpdatePostRequest extends FormRequest
{
 public function authorize(): bool {return true;}
 public function rules(): array{return ['title'=>['sometimes','required','string','max:200'],'content'=>['sometimes','required','string'],'file'=>['nullable','file','mimes:jpg,jpeg,png,pdf,doc,docx,txt,zip','max:5120'],'remove_file'=>['sometimes','boolean']];}
 public function messages():array{return ['file.max'=>'Ukuran file maksimal 5 MB.','file.mimes'=>'Tipe file harus gambar, PDF, dokumen Office, txt, atau zip.','file.uploaded'=>'File gagal diunggah, periksa ukuran file.'];}
}
