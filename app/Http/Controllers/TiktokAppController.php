<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use TruongBo\TiktokApi\Facades\TiktokApiFacade;

class TiktokAppController extends Controller
{
    public function regions(): JsonResponse
    {
        $data = Cache::remember('tt:regions', 86400, fn () =>
            TiktokApiFacade::getRegions('GET')
        );

        return response()->json($data);
    }

    public function trending(Request $r): JsonResponse
    {
        $region = preg_replace('/[^A-Z]/i', '', (string) $r->query('region', 'VN')) ?: 'VN';
        $count  = min(max((int) $r->query('count', 10), 1), 30);

        $data = Cache::remember("tt:trending:{$region}:{$count}", 60, fn () =>
            TiktokApiFacade::getTrendingVideo('GET', $region, $count)
        );

        return response()->json($data);
    }

    public function download(Request $r): JsonResponse
    {
        $url = (string) $r->query('url', '');
        $hd  = (int) $r->query('hd', 1);
        if ($url === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:dl:' . md5($url . ':' . $hd), 300, fn () =>
            TiktokApiFacade::getVideoNoWaterMark('GET', $url, $hd)
        );

        return response()->json($data);
    }

    public function searchVideos(Request $r): JsonResponse
    {
        $kw     = (string) $r->query('keyword', '');
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if ($kw === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:sv:' . md5("{$kw}:{$count}:{$cursor}"), 120, fn () =>
            TiktokApiFacade::getVideoByKeyword('GET', $kw, $count, $cursor)
        );

        return response()->json($data);
    }

    public function searchHashtags(Request $r): JsonResponse
    {
        $kw     = (string) $r->query('keyword', '');
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if ($kw === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:sh:' . md5("{$kw}:{$count}:{$cursor}"), 120, fn () =>
            TiktokApiFacade::getHashTagBYKeyword('GET', $kw, $count, $cursor)
        );

        return response()->json($data);
    }

    public function hashtagInfo(Request $r): JsonResponse
    {
        $name = (string) $r->query('challenge_name', '');
        if ($name === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:hi:' . md5($name), 300, fn () =>
            TiktokApiFacade::getHashTagDetail('GET', $name)
        );

        return response()->json($data);
    }

    public function hashtagPosts(Request $r): JsonResponse
    {
        $id     = (int) $r->query('challenge_id', 0);
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if (!$id) {
            return response()->json([]);
        }

        $data = Cache::remember("tt:hp:{$id}:{$count}:{$cursor}", 120, fn () =>
            TiktokApiFacade::getVideoByHashTag('GET', $id, $count, $cursor)
        );

        return response()->json($data);
    }

    public function comments(Request $r): JsonResponse
    {
        $url    = (string) $r->query('url', '');
        $count  = min(max((int) $r->query('count', 15), 1), 50);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if ($url === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:cm:' . md5("{$url}:{$count}:{$cursor}"), 120, fn () =>
            TiktokApiFacade::getCommentsVideo('GET', $url, $count, $cursor)
        );

        return response()->json($data);
    }

    public function musicInfo(Request $r): JsonResponse
    {
        $url = (string) $r->query('url', '');
        if ($url === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:mi:' . md5($url), 300, fn () =>
            TiktokApiFacade::getMusicDetail('GET', $url)
        );

        return response()->json($data);
    }

    public function musicPosts(Request $r): JsonResponse
    {
        $id     = (int) $r->query('music_id', 0);
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if (!$id) {
            return response()->json([]);
        }

        $data = Cache::remember("tt:mp:{$id}:{$count}:{$cursor}", 120, fn () =>
            TiktokApiFacade::getVideosByMusicId('GET', $id, $count, $cursor)
        );

        return response()->json($data);
    }

    public function userSimilar(Request $r): JsonResponse
    {
        $uid   = (string) $r->query('unique_id', '');
        $count = min(max((int) $r->query('count', 10), 1), 50);
        if ($uid === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:us:' . md5("{$uid}:{$count}"), 300, fn () =>
            TiktokApiFacade::getSimilarUsers('GET', $uid, $count)
        );

        return response()->json($data);
    }

    public function userPosts(Request $r): JsonResponse
    {
        $uid    = (string) $r->query('unique_id', '');
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if ($uid === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:up:' . md5("{$uid}:{$count}:{$cursor}"), 120, fn () =>
            TiktokApiFacade::getVideosByUser('GET', $uid, $count, $cursor)
        );

        return response()->json($data);
    }

    public function userLiked(Request $r): JsonResponse
    {
        $uid    = (string) $r->query('unique_id', '');
        $count  = min(max((int) $r->query('count', 12), 1), 30);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if ($uid === '') {
            return response()->json([]);
        }

        $data = Cache::remember('tt:ul:' . md5("{$uid}:{$count}:{$cursor}"), 120, fn () =>
            TiktokApiFacade::getUserLiked('GET', $uid, $count, $cursor)
        );

        return response()->json($data);
    }

    public function userFollowers(Request $r): JsonResponse
    {
        $id     = (int) $r->query('user_id', 0);
        $count  = min(max((int) $r->query('count', 50), 1), 50);
        $time   = max((int) $r->query('time', 0), 0);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if (!$id) {
            return response()->json([]);
        }

        $data = Cache::remember("tt:ufw:{$id}:{$count}:{$time}:{$cursor}", 180, fn () =>
            TiktokApiFacade::getUserFollowers('GET', $id, $count, $time, $cursor)
        );

        return response()->json($data);
    }

    public function userFollowing(Request $r): JsonResponse
    {
        $id     = (int) $r->query('user_id', 0);
        $count  = min(max((int) $r->query('count', 50), 1), 50);
        $time   = max((int) $r->query('time', 0), 0);
        $cursor = max((int) $r->query('cursor', 0), 0);
        if (!$id) {
            return response()->json([]);
        }

        $data = Cache::remember("tt:ufg:{$id}:{$count}:{$time}:{$cursor}", 180, fn () =>
            TiktokApiFacade::getUserFollowing('GET', $id, $count, $time, $cursor)
        );

        return response()->json($data);
    }
}
