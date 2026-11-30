<?php

namespace Tests\Feature\Security;

use App\Models\News;
use App\Models\Subscribers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PublicEndpointsTest extends TestCase
{
    use RefreshDatabase;

    private function member(int $memberId, int $ssn): Subscribers
    {
        return Subscribers::create([
            'member_id' => $memberId, 'name' => "عضو {$memberId}", 'slug' => "member-{$memberId}",
            'ssn' => $ssn, 'birthdate' => '1990-01-01', 'mobile_no' => 1012345600 + $memberId,
            'address' => 'عنوان خاص', 'job' => 'مهندس', 'status' => 1,
        ]);
    }

    public function test_ocr_endpoint_needs_the_engine_key(): void
    {
        $data = ['name' => 'اسم', 'address' => 'عنوان', 'nid' => '29001011234567', 'birth_date' => '1990-01-01', 'mobile' => '01012345678'];

        $this->postJson('/api/ocr-data', $data)->assertUnauthorized();
        $this->postJson('/api/ocr-data', $data, ['X-Api-Key' => 'wrong'])->assertUnauthorized();
        $this->postJson('/api/ocr-data', $data, ['X-Api-Key' => 'test-ocr-key'])->assertCreated();

        $this->assertDatabaseCount('ocr_data', 1);
    }

    public function test_member_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/member/login', ['ssn' => '29001011234567', 'password' => 'guess'.$i]);
        }

        $this->postJson('/api/member/login', ['ssn' => '29001011234567', 'password' => 'guess'])->assertStatus(429);
    }

    public function test_guests_cannot_edit_or_delete_comments(): void
    {
        $commentId = $this->comment(ownerId: null);

        $this->putJson("/api/news/1/comments/{$commentId}", ['content' => 'تم التلاعب'])->assertUnauthorized();
        $this->deleteJson("/api/news/1/comments/{$commentId}")->assertUnauthorized();

        $this->assertDatabaseHas('news_comments', ['id' => $commentId]);
    }

    public function test_a_member_cannot_edit_or_delete_another_members_comment(): void
    {
        $owner = $this->member(15, 29001011234567);
        $other = $this->member(16, 29001011234568);
        $commentId = $this->comment(ownerId: $owner->id);

        Sanctum::actingAs($other);
        $this->putJson("/api/news/1/comments/{$commentId}", ['content' => 'تم التلاعب'])->assertForbidden();
        $this->deleteJson("/api/news/1/comments/{$commentId}")->assertForbidden();

        $this->assertDatabaseHas('news_comments', ['id' => $commentId]);
    }

    public function test_a_member_can_delete_their_own_comment(): void
    {
        $owner = $this->member(15, 29001011234567);
        $commentId = $this->comment(ownerId: $owner->id);

        Sanctum::actingAs($owner);
        $this->deleteJson("/api/news/1/comments/{$commentId}")->assertOk();

        $this->assertDatabaseMissing('news_comments', ['id' => $commentId]);
    }

    public function test_a_member_can_edit_their_own_comment(): void
    {
        $owner = $this->member(15, 29001011234567);
        $commentId = $this->comment(ownerId: $owner->id);

        Sanctum::actingAs($owner);
        $this->putJson("/api/news/1/comments/{$commentId}", ['content' => 'بعد التعديل'])->assertOk();

        $this->assertDatabaseHas('news_comments', ['id' => $commentId, 'content' => 'بعد التعديل']);
    }

    public function test_logged_in_member_becomes_owner_of_new_comment(): void
    {
        $member = $this->member(15, 29001011234567);
        $this->comment(ownerId: null);

        // A real bearer token, as the mobile app sends it on this public route.
        $token = $member->createToken('test')->plainTextToken;
        $this->withToken($token)
            ->postJson('/api/news/1/comments', ['author' => 'عضو', 'content' => 'تعليق جديد'])
            ->assertCreated();

        $this->assertDatabaseHas('news_comments', ['content' => 'تعليق جديد', 'subscriber_id' => $member->id]);
    }

    private function comment(?int $ownerId): int
    {
        if (! News::find(1)) {
            News::forceCreate(['id' => 1, 'title' => 'خبر', 'description' => 'نص', 'category' => 'عام', 'posted_by' => 'admin']);
        }

        return DB::table('news_comments')->insertGetId([
            'author' => 'عضو', 'content' => 'تعليق', 'news_id' => 1, 'subscriber_id' => $ownerId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
