<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function tradingUser(float $balance = 10000): User
{
    $user = User::factory()->create();

    $user->forceFill([
        'email_verified_at' => now(),
        'balance' => $balance,
    ])->save();

    return $user;
}

it('lists every stock on the stocks desk', function () {
    $response = $this->actingAs(tradingUser())->get(route('user.stocks'))->assertOk();

    foreach (['TSLA', 'AMZN', 'AAPL', 'NVDA', 'MSFT', 'META', 'GOOGL', 'ASML', 'SAP', 'KO', 'AIR', 'CVX', 'PEP', 'PSNY', 'AMD', 'PLTR', 'AVGO', 'DE', 'NTR', 'ADM', 'LLY', 'MDT', 'ALV', 'XOM', 'NEE', 'ENPH', 'JPM', 'SIE', 'ADS', 'NESN', 'NVS', 'TTE', 'SMSN', 'BYDDY', 'TSM', 'TM', 'RELIANCE', 'SHEL', 'SPCX'] as $symbol) {
        $response->assertSee($symbol);
    }

    $response
        ->assertSee('Alphabet (Google)')
        ->assertSee('ASML Holding')
        ->assertSee('SAP SE')
        ->assertSee('Coca-Cola Co.')
        ->assertSee('Airbus SE')
        ->assertSee('Chevron Corp.')
        ->assertSee('PepsiCo, Inc.')
        ->assertSee('Polestar Automotive')
        ->assertSee('Advanced Micro Devices')
        ->assertSee('Palantir Technologies')
        ->assertSee('Broadcom Inc.')
        ->assertSee('Deere & Company')
        ->assertSee('Nutrien Ltd.')
        ->assertSee('Archer-Daniels-Midland')
        ->assertSee('Eli Lilly and Company')
        ->assertSee('Medtronic plc')
        ->assertSee('Allianz SE')
        ->assertSee('Exxon Mobil Corp.')
        ->assertSee('NextEra Energy')
        ->assertSee('Enphase Energy')
        ->assertSee('JPMorgan Chase & Co.')
        ->assertSee('Siemens AG')
        ->assertSee('Adidas AG')
        ->assertSee('Nestlé S.A.')
        ->assertSee('Novartis AG')
        ->assertSee('TotalEnergies SE')
        ->assertSee('Samsung Electronics')
        ->assertSee('BYD Company Ltd.')
        ->assertSee('Taiwan Semiconductor (TSMC)')
        ->assertSee('Toyota Motor Corp.')
        ->assertSee('Reliance Industries')
        ->assertSee('Shell plc')
        ->assertSee('SpaceX');
});

it('shows the newly added stocks in the ticker tape', function () {
    $this->actingAs(tradingUser())->get(route('user.stocks'))
        ->assertOk()
        ->assertSee('NASDAQ:GOOGL', false)
        ->assertSee('NASDAQ:ASML', false)
        ->assertSee('NYSE:SAP', false)
        ->assertSee('NYSE:KO', false)
        ->assertSee('EURONEXT:AIR', false)
        ->assertSee('NYSE:CVX', false)
        ->assertSee('NASDAQ:PEP', false)
        ->assertSee('NASDAQ:PSNY', false)
        ->assertSee('NASDAQ:AMD', false)
        ->assertSee('NASDAQ:PLTR', false)
        ->assertSee('NASDAQ:AVGO', false)
        ->assertSee('NYSE:DE', false)
        ->assertSee('NYSE:NTR', false)
        ->assertSee('NYSE:ADM', false)
        ->assertSee('NYSE:LLY', false)
        ->assertSee('NYSE:MDT', false)
        ->assertSee('XETR:ALV', false)
        ->assertSee('NYSE:XOM', false)
        ->assertSee('NYSE:NEE', false)
        ->assertSee('NASDAQ:ENPH', false)
        ->assertSee('NYSE:JPM', false)
        ->assertSee('XETR:SIE', false)
        ->assertSee('XETR:ADS', false)
        ->assertSee('SIX:NESN', false)
        ->assertSee('NYSE:NVS', false)
        ->assertSee('NYSE:TTE', false)
        ->assertSee('LSE:SMSN', false)
        ->assertSee('OTC:BYDDY', false)
        ->assertSee('NYSE:TSM', false)
        ->assertSee('NYSE:TM', false)
        ->assertSee('NSE:RELIANCE', false)
        ->assertSee('NYSE:SHEL', false)
        ->assertSee('NASDAQ:SPCX', false);
});

it('can buy each newly added stock', function (string $symbol, string $name) {
    Mail::fake();

    $user = tradingUser();

    $this->actingAs($user)->post(route('user.trade'), [
        'market' => 'stocks',
        'symbol' => $symbol,
        'amount' => 250,
    ])->assertRedirect(route('user.stocks'));

    $trade = $user->trades()->firstOrFail();

    expect($trade->symbol)->toBe($symbol)
        ->and($trade->name)->toBe($name)
        ->and((float) $trade->amount)->toBe(250.0)
        ->and($trade->market)->toBe('stocks')
        ->and((float) $user->fresh()->balance)->toBe(9750.0);
})->with([
    ['ASML', 'ASML Holding'],
    ['SAP', 'SAP SE'],
    ['KO', 'Coca-Cola Co.'],
    ['AIR', 'Airbus SE'],
    ['CVX', 'Chevron Corp.'],
    ['PEP', 'PepsiCo, Inc.'],
    ['GOOGL', 'Alphabet (Google)'],
    ['PSNY', 'Polestar Automotive'],
    ['AMD', 'Advanced Micro Devices'],
    ['PLTR', 'Palantir Technologies'],
    ['AVGO', 'Broadcom Inc.'],
    ['DE', 'Deere & Company'],
    ['NTR', 'Nutrien Ltd.'],
    ['ADM', 'Archer-Daniels-Midland'],
    ['LLY', 'Eli Lilly and Company'],
    ['MDT', 'Medtronic plc'],
    ['ALV', 'Allianz SE'],
    ['XOM', 'Exxon Mobil Corp.'],
    ['NEE', 'NextEra Energy'],
    ['ENPH', 'Enphase Energy'],
    ['JPM', 'JPMorgan Chase & Co.'],
    ['SIE', 'Siemens AG'],
    ['ADS', 'Adidas AG'],
    ['NESN', 'Nestlé S.A.'],
    ['NVS', 'Novartis AG'],
    ['TTE', 'TotalEnergies SE'],
    ['SMSN', 'Samsung Electronics'],
    ['BYDDY', 'BYD Company Ltd.'],
    ['TSM', 'Taiwan Semiconductor (TSMC)'],
    ['TM', 'Toyota Motor Corp.'],
    ['RELIANCE', 'Reliance Industries'],
    ['SHEL', 'Shell plc'],
    ['SPCX', 'SpaceX'],
]);
