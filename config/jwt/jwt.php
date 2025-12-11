<?php
namespace Config\Jwt;

use DateTimeImmutable;
use DateTimeZone;
use Lcobucci\JWT\Builder;
use Lcobucci\JWT\JwtFacade;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\Clock\SystemClock; 
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;

class Jwt
{
    
    private static $key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9@';
    private static $issuer = 'https://localhost:4200';

    public static function Check(string $generated){
        try {
            
            $key = InMemory::plainText(base64_encode(self::$key));
            
           
            $config = Configuration::forSymmetricSigner(
                new Sha256(),
                $key
            );

            
            $token = $config->parser()->parse($generated);

            
            
            $clock = new SystemClock(new DateTimeZone('UTC'));

            $constraints = [
                new IssuedBy(self::$issuer), 
                new LooseValidAt($clock),
            ];

           
            return $config->validator()->validate($token, ...$constraints);

        } catch (\Throwable $th) {

            return false;
        }
    }

   
    
    public static function SignIn($data){
        $key = InMemory::plainText(base64_encode(self::$key));
        $clock = new SystemClock(new DateTimeZone('UTC'));

        $token = (new JwtFacade())->issue(
            new Sha256(),
            $key,
            static fn(
                Builder $builder,
                DateTimeImmutable $issuedAt,
            ): Builder => $builder
                ->issuedBy(self::$issuer)
                ->expiresAt($issuedAt->modify('+1 hour'))
                ->withClaim('data', $data)
        );

        return $token->toString();
    }
    
    public static function GetData(string $generated){
        try {
            $key = InMemory::plainText(base64_encode(self::$key));
            $config = Configuration::forSymmetricSigner(new Sha256(), $key);
            $token = $config->parser()->parse($generated);
            return $token->claims()->get('data');
        } catch (\Throwable $th) {
            return null;
        }
    }
}