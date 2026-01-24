<?php

namespace App;

enum TaskStatus: string
{
    case DRAFT = 'draft';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';
    case ARCHIVED = 'archived';
}
