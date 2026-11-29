<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Models\User;
class BlogApiTest extends TestCase
{
 use RefreshDatabase;
 public function test_public_get_and_missing_record(): void
 {
   $this->getJson('/api/posts')->assertOk();
   $this->getJson('/api/posts/9999')->assertNotFound();
 }
 public function test_validation_and_owner_access(): void
 {
   $b=User::factory()->create();$a=User::factory()->create();
   $this->postJson('/api/posts',['title'=>'A','content'=>'Isi'])->assertUnauthorized();
   $this->actingAs($b,'sanctum')->postJson('/api/posts',['title'=>'','content'=>'Isi'])->assertUnprocessable();
   $id=$this->actingAs($b,'sanctum')->postJson('/api/posts',['title'=>'Judul','content'=>'Isi'])->assertCreated()->json('id');
   $this->actingAs($a,'sanctum')->patchJson('/api/posts/'.$id,['title'=>'Beda'])->assertForbidden();
   $this->actingAs($a,'sanctum')->deleteJson('/api/posts/'.$id)->assertForbidden();
   $this->actingAs($b,'sanctum')->patchJson('/api/posts/'.$id,['title'=>'Baru'])->assertOk();
   $this->actingAs($b,'sanctum')->deleteJson('/api/posts/'.$id)->assertOk();
 }
 public function test_file_upload_private_and_invalid_extension(): void
 {
   Storage::fake('local');$u=User::factory()->create();
   $id=$this->actingAs($u,'sanctum')->post('/api/posts',['title'=>'Lampiran','content'=>'Isi','file'=>UploadedFile::fake()->image('cover.png')],['Accept'=>'application/json'])->assertCreated()->json('id');
   $this->get('/api/posts/'.$id.'/file')->assertOk();
   $this->actingAs($u,'sanctum')->post('/api/posts',['title'=>'Salah','content'=>'Isi','file'=>UploadedFile::fake()->create('virus.ino',3)],['Accept'=>'application/json'])->assertUnprocessable();
 }
}
