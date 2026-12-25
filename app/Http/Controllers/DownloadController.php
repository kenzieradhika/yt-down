<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class DownloadController
{
    private function videoId(string $url): ?string
    {
        $parts = parse_url(str_contains($url, '://') ? $url : 'https://'.$url);
        if (($parts['scheme'] ?? '') !== 'https') return null;
        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        parse_str($parts['query'] ?? '', $query);
        $key = null;
        if (in_array($host, ['youtu.be','www.youtu.be'], true)) {
            $key = $path;
        } elseif (in_array($host, ['youtube.com','www.youtube.com','m.youtube.com','music.youtube.com'], true)) {
            if ($path === 'watch') $key = $query['v'] ?? null;
            elseif (preg_match('~^(?:shorts|live|embed)/([^/]+)$~D', $path, $m)) $key = $m[1];
        }
        return is_string($key) && preg_match('/^[a-zA-Z0-9_-]{11}$/D', $key) ? $key : null;
    }

    public function __invoke(Request $request)
    {
        $format = $request->input('format');
        $q = $request->input('quality');
        $key = $this->videoId(is_string($request->link) ? substr(trim($request->link),0,2048) : '');
        $allowed = match ($format) {
            'mp3' => ['128','192','320'],
            'mp4' => ['360','720','1080'],
            default => [],
        };
        if (!$key || !in_array($q, $allowed, true)) {
            return response()->json(['message'=>'Periksa tautan video YouTube dan kualitas yang dipilih.'], 422);
        }
        set_time_limit(0);
        $dir = storage_path('app/private/'.Str::uuid());
        File::ensureDirectoryExists($dir, 0700);
        $cleanup = static fn() => File::deleteDirectory($dir);
        app()->terminating($cleanup);
        $audio = $format === 'mp3';
        $selector = $audio ? 'ba/b' : "bv[height<=$q]+ba/b[height<=$q]";
        $out = "$dir/Saku-$key.$format";
        try {
            $download = new Process([
                'yt-dlp','--ignore-config','--js-runtimes','node','--no-playlist',
                '--no-progress','--no-cache-dir','--max-filesize','500M',
                '--match-filter','!is_live & duration <= 3600','--socket-timeout','20',
                '--retries','2','-f',$selector,'--merge-output-format','mkv',
                '-o','source.%(ext)s',"https://www.youtube.com/watch?v=$key"
            ], $dir);
            $download->setTimeout(900)->mustRun();
            $files = glob("$dir/source.*");
            if (count($files)!==1 || str_ends_with($files[0],'.part')) {
                throw new \RuntimeException('Video tidak tersedia atau melebihi batas.');
            }
            $args = $audio
                ? ['-map','0:a:0','-vn','-c:a','libmp3lame','-b:a',$q.'k']
                : ['-map','0:v:0','-map','0:a:0','-c:v','libx264','-preset','veryfast',
                   '-crf','21','-pix_fmt','yuv420p','-vf','pad=ceil(iw/2)*2:ceil(ih/2)*2',
                   '-c:a','aac','-b:a','160k','-movflags','+faststart'];
            $convert = new Process(['ffmpeg','-nostdin','-loglevel','error','-i',$files[0], ...$args, $out], $dir);
            $convert->setTimeout(1800)->mustRun();
            return response()->download($out,basename($out),[
                'Content-Type'=>$audio ? 'audio/mpeg' : 'video/mp4',
                'Cache-Control'=>'private, no-store'
            ])->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            logger()->warning(Str::limit($e->getMessage(),1500));
            return response()->json(['message'=>'Video gagal diproses. Pastikan video publik, berdurasi maksimal 1 jam, dan kualitasnya tersedia.'], 422);
        }
    }
}
