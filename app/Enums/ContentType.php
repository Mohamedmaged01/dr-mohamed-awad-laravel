<?php

namespace App\Enums;

enum ContentType: string
{
    case Article = 'article';
    case Video = 'video';
    case Faq = 'faq';
    case SuccessStory = 'success_story';
    case News = 'news';
    case Offer = 'offer';
}
