<?php
require_once 'Virus.php';

class VirusEvolution {
    public function createMutatedClone(Virus $prototype, string $newNameSuffix): Virus {
        $clone = clone $prototype;
        $clone->name .= " " . $newNameSuffix;
        $clone->weight += 0.5;

        return $clone;
    }
}