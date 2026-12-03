<?php

namespace Tests\Unit;

use App\GatewayWorker\SocketAuthenticator;
use App\GatewayWorker\SystemSocketChannelHandler;
use Modules\Kefu\Services\WebSocketService;
use PHPUnit\Framework\TestCase;

class SocketAuthenticatorTest extends TestCase
{
    /** @var SocketAuthenticator */
    private $authenticator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->authenticator = new SocketAuthenticator([
            'member' => [
                'role' => 'api',
                'id_field' => 'req_member_id',
                'uid_prefix' => 'member',
            ],
            'kefu' => [
                'role' => 'ser_kefu',
                'id_field' => 'req_kefu_id',
                'uid_prefix' => 'kefu',
            ],
        ]);
    }

    public function testMemberCanOnlyBindSignedMemberIdentity(): void
    {
        $result = $this->authenticator->validateClaims([
            'identity' => 'member',
            'req_member_id' => 12,
        ], [
            'sub' => 12,
            'role' => 'api',
        ]);

        $this->assertSame('member:12', $result['uid']);
        $this->assertSame(12, $result['subject']);
    }

    public function testKefuCanOnlyBindSignedKefuIdentity(): void
    {
        $result = $this->authenticator->validateClaims([
            'identity' => 'kefu',
            'req_kefu_id' => '8',
        ], [
            'sub' => '8',
            'role' => 'ser_kefu',
        ]);

        $this->assertSame('kefu:8', $result['uid']);
    }

    public function testMissingTokenIsRejectedBeforeJwtParsing(): void
    {
        $this->assertNull($this->authenticator->authenticate([
            'identity' => 'member',
            'req_member_id' => 12,
        ]));
    }

    public function testLegitimateMemberAndKefuHeartbeatsRemainAccepted(): void
    {
        $this->assertTrue((new SystemSocketChannelHandler())->handleMessage('client-1', [
            'identity' => 'member',
            'mode' => 'PING',
        ]));

        $this->assertTrue((new WebSocketService())->handleMessage('client-2', [
            'identity' => 'kefu',
            'mode' => 'PING',
        ]));
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('invalidIdentityProvider')]
    public function testInvalidIdentityClaimsAreRejected(array $message, array $claims): void
    {
        $this->assertNull($this->authenticator->validateClaims($message, $claims));
    }

    public static function invalidIdentityProvider(): array
    {
        return [
            'missing identity' => [
                ['req_member_id' => 12],
                ['sub' => 12, 'role' => 'api'],
            ],
            'unknown identity' => [
                ['identity' => 'system', 'req_member_id' => 12],
                ['sub' => 12, 'role' => 'api'],
            ],
            'member id differs from token subject' => [
                ['identity' => 'member', 'req_member_id' => 99],
                ['sub' => 12, 'role' => 'api'],
            ],
            'member token cannot bind kefu' => [
                ['identity' => 'kefu', 'req_kefu_id' => 12],
                ['sub' => 12, 'role' => 'api'],
            ],
            'kefu token cannot bind member' => [
                ['identity' => 'member', 'req_member_id' => 12],
                ['sub' => 12, 'role' => 'ser_kefu'],
            ],
            'zero id' => [
                ['identity' => 'member', 'req_member_id' => 0],
                ['sub' => 0, 'role' => 'api'],
            ],
            'non numeric id' => [
                ['identity' => 'member', 'req_member_id' => 'admin'],
                ['sub' => 12, 'role' => 'api'],
            ],
            'fractional id' => [
                ['identity' => 'member', 'req_member_id' => 12.5],
                ['sub' => 12.5, 'role' => 'api'],
            ],
            'integer overflow' => [
                ['identity' => 'member', 'req_member_id' => '999999999999999999999'],
                ['sub' => '999999999999999999999', 'role' => 'api'],
            ],
        ];
    }
}
