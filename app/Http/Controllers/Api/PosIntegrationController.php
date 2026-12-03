namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class PosIntegrationController extends Controller
{
    public function testPosConnection()
    {
        try {
            $response = Http::withToken('2|8vQAR6CgdDBV6RJtqbHsP6c2vDAMr480fZxC7mFd06af9ccf')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->get('http://18.219.244.186:8080/api/v1/products');

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully connected to Laracarte POS API!',
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Connection error: ' . $e->getMessage()
            ], 500);
        }
    }
}