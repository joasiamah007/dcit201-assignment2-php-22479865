<?php
// Asiamah Joseph Owereko (22479865)  Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}