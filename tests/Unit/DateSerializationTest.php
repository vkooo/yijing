<?php

namespace Tests\Unit;

use App\Models\BaseModel;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DateSerializationTest extends TestCase
{
    public static function modelClasses(): array
    {
        return [
            'business' => [BaseModel::class],
            'admin' => [\App\Models\Auth\User::class],
            'member' => [\App\Models\Member\Member::class],
            'customer service' => [\Modules\Kefu\Models\Kefu::class],
            'default user' => [\App\User::class],
            'module business' => [\Modules\Article\Models\Article::class],
        ];
    }

    #[DataProvider('modelClasses')]
    public function testModelJsonPreservesLocalDatabaseTimestamps(string $modelClass): void
    {
        config(['app.timezone' => 'Asia/Shanghai']);
        $model = new $modelClass();
        $model->setAppends([])->setRawAttributes([
            'created_at' => '2026-07-15 14:15:58',
            'updated_at' => '2026-07-16 15:16:59',
        ], true);

        $data = json_decode($model->toJson(), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('2026-07-15 14:15:58', $data['created_at']);
        $this->assertSame('2026-07-16 15:16:59', $data['updated_at']);
        $this->assertSame('2026-07-15 14:15:58', $model->getRawOriginal('created_at'));
    }

    public function testDateCastsUseConfiguredTimezoneWithoutMutatingDates(): void
    {
        config(['app.timezone' => 'Asia/Shanghai']);
        $mutable = Carbon::parse('2026-07-15 06:15:58', 'UTC');
        $immutable = CarbonImmutable::parse('2026-07-16 07:16:59', 'UTC');
        $model = new BaseModel();
        $model->mergeCasts(['verified_at' => 'datetime', 'expires_at' => 'immutable_datetime']);
        $model->setRawAttributes(['verified_at' => $mutable, 'expires_at' => $immutable]);

        $data = $model->toArray();

        $this->assertSame('2026-07-15 14:15:58', $data['verified_at']);
        $this->assertSame('2026-07-16 15:16:59', $data['expires_at']);
        $this->assertSame('2026-07-15 06:15:58', $mutable->format('Y-m-d H:i:s'));
        $this->assertSame('UTC', $mutable->getTimezone()->getName());
        $this->assertSame('UTC', $immutable->getTimezone()->getName());
    }

    public function testNullDatesAndCustomCastFormatsArePreserved(): void
    {
        $model = new BaseModel();
        $model->mergeCasts(['birthday' => 'date:Y-m-d', 'verified_at' => 'datetime']);
        $model->setRawAttributes([
            'created_at' => null,
            'verified_at' => null,
            'birthday' => '2000-07-15',
        ]);

        $data = $model->toArray();

        $this->assertNull($data['created_at']);
        $this->assertNull($data['verified_at']);
        $this->assertSame('2000-07-15', $data['birthday']);
    }
}
