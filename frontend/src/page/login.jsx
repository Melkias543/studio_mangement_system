import img1 from './image/img1.jpg';
import { Link, useNavigate } from "react-router-dom"
import { useState } from "react";
import { Button } from "@/components/ui/button"
import {
  Card,
  CardContent,
  CardFooter,
  CardHeader,
} from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import api from "@/lib/api";

export function Login1() {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError("");
    try {
      const { data } = await api.post("/login", { email, password });
      if (data?.success) {
        const token = data?.data?.token;
        if (token) localStorage.setItem("auth_token", token);
        navigate("/our-studio");
      } else if (data?.requires_otp) {
        setError("Your email is not verified. Please sign up again to receive a verification code.");
      } else {
        setError(data?.message || "Login failed");
      }
    } catch (err) {
      const msg = err?.response?.data?.message || "Login failed";
      setError(msg);
    } finally {
      setLoading(false);
    }
  };
  return (
    <div className="flex flex-col md:flex-row min-h-screen w-full">
      {/* Left Image Section */}
      <div className="w-full md:w-1/2 h-64 md:h-auto">
        <img 
          className="w-full h-full object-cover opacity-70" 
          src={img1} 
          alt="login background" 
        />
      </div>

      {/* Right Form Section */}
      <div className="w-full md:w-1/2 flex items-center justify-center bg-white px-6">
        <Card className="w-full max-w-md p-6 shadow-none rounded-none border-none">
          <CardHeader>
            <h2 className="text-3xl font-semibold text-center">
              Sign In
            </h2>
          </CardHeader>
          <CardContent>
            <form className="flex flex-col gap-4" onSubmit={handleLogin}>
              {error && (
                <div className="text-red-600 text-sm">{error}</div>
              )}
              <Input 
                type="email" 
                placeholder="Email" 
                required 
                className="h-12"
                value={email}
                onChange={(e)=>setEmail(e.target.value)}
              />
              <Input 
                type="password" 
                placeholder="Password" 
                required 
                className="h-12"
                value={password}
                onChange={(e)=>setPassword(e.target.value)}
              />
            </form>
          </CardContent>
          <CardFooter className="flex flex-col gap-3">
            <Button onClick={handleLogin} disabled={loading} className="w-full bg-black text-white hover:bg-gray-800">
              {loading ? "Logging in..." : "Login"}
            </Button>
            <h2 className="text-sm">
              Don’t have an account?{" "}
              <Link to='/signup' className="text-blue-500">
                Signup Here
              </Link>
            </h2>
          </CardFooter>
        </Card>
      </div>
    </div>
  )
}
