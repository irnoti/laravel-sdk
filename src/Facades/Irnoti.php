<?php

namespace Irnoti\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Irnoti\Client;

/**
 * @method static \Irnoti\Resources\Sms sms()
 * @method static \Irnoti\Resources\Phonebook phonebook()
 * @method static \Irnoti\Resources\Broker broker()
 * @method static \Irnoti\Resources\Wallet wallet()
 * @method static \Irnoti\Resources\Email email()
 * @method static \Irnoti\Resources\Tts tts()
 * @method static \Irnoti\Resources\Ai ai()
 * @method static \Irnoti\Resources\Video video()
 * @method static \Irnoti\Resources\Verify verify()
 * @method static \Irnoti\Resources\Services services()
 * @method static \Irnoti\Resources\Voip voip()
 * @method static \Irnoti\Resources\LinkTracker linkTracker()
 * @method static \Irnoti\Resources\NumberBanks numberBanks()
 * @method static \Irnoti\Resources\ProjectSms projectSms()
 * @method static \Irnoti\Resources\Bots bots()
 * @method static \Irnoti\Resources\Push push()
 * @method static \Irnoti\Resources\VoipRouting voipRouting()
 * @method static \Irnoti\Resources\VoipSip voipSip()
 * @method static \Irnoti\Resources\VoipLive voipLive()
 * @method static \Irnoti\Resources\VoipCampaign voipCampaign()
 * @method static \Irnoti\Resources\VoipRecords voipRecords()
 * @method static \Irnoti\Resources\VoipReports voipReports()
 * @method static \Irnoti\Resources\VoipFlow voipFlow()
 * @method static \Irnoti\Resources\VoipNotify voipNotify()
 * @method static \Irnoti\Resources\VoipWorkspaces voipWorkspaces()
 * @method static mixed request(string $method, string $path, array $query = [], mixed $body = null, array $headers = [])
 * @method static Client withApiKey(string $apiKey)
 *
 * @see Client
 */
class Irnoti extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Client::class;
    }
}
