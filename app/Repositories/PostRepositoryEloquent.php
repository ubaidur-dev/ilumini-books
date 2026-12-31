<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\PostRepository;
use App\Models\Post;
use App\Validators\PostValidator;






class PostRepositoryEloquent extends BaseRepository implements PostRepository
{
    




    public function model()
    {
        return Post::class;
    }

    

    


    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
