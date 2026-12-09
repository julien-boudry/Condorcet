<?php declare(strict_types=1);

use CondorcetPHP\Condorcet\Election;
use CondorcetPHP\Condorcet\Algo\Tools\TieBreakersCollection;

test('tie breaker with another methods', function (string $method): void {
    $election = new Election;
    $election->parseCandidates('A;B;C');
    $election->parseVotes("A>B>C * 3\nB>C>A * 2\nC>A>B");

    $B = $election->getCandidateKey('B');
    $C = $election->getCandidateKey('C');

    expect(TieBreakersCollection::tieBreakerWithAnotherMethods($election, [$method], [$B, $C]))->toBe([$B]);
})->with([
    'ranks as arrays' => 'Schulze',
    'ranks as integers' => 'Kemeny-Young',
]);
