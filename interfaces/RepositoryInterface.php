<?php

namespace app\interfaces;

interface RepositoryInterface{
    public function create(array $data);
    public function get() : array;
    public function update(array $data);
    public function delete(int $data);
    public function exists(int $id): bool;

}