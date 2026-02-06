import { Link, useNavigate } from "react-router-dom"
import { useState } from "react";
import img1 from './image/img1.jpg';
import { Button } from "@/components/ui/button"
import {
  Card,
  CardContent,
  CardFooter,
  CardHeader,
} from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import api from "@/lib/api";

export function Sign1() {
  const navigate = useNavigate();
  const [form, setForm] = useState({
    full_name: "",
    phone: "",
    email: "",
    password: "",
    password_confirmation: "",
  });
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [otpMode, setOtpMode] = useState(false);
  const [otpCode, setOtpCode] = useState("");
  const [tempUserId, setTempUserId] = useState("");

  const handleChange = (e) => {
    const { name, value } = e.target;
    setForm((prev) => ({ ...prev, [name]: value }));
  };

  const handleRegister = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError("");
    try {
      const { data } = await api.post("/register", form);
      if (data?.success) {
        setTempUserId(data.data?.temp_user_id || "");
        setOtpMode(true);
      } else {
        setError(data?.message || "Registration failed");
      }
    } catch (err) {
      const msg = err?.response?.data?.message || "Registration failed";
      const errs = err?.response?.data?.errors;
      setError(
        errs ? Object.values(errs).flat().join("\n") : msg
      );
    } finally {
      setLoading(false);
    }
  };

  const handleVerify = async () => {
    if (!otpCode || !tempUserId) return;
    setLoading(true);
    setError("");
    try {
      const { data } = await api.post("/verify-otp", {
        temp_user_id: tempUserId,
        code: otpCode,
      });
      if (data?.success) {
        const token = data?.data?.token;
        if (token) localStorage.setItem("auth_token", token);
        navigate("/our-studio");
      } else {
        setError(data?.message || "Verification failed");
      }
    } catch (err) {
      const msg = err?.response?.data?.message || "Verification failed";
      setError(msg);
    } finally {
      setLoading(false);
    }
  };

  const handleResend = async () => {
    if (!tempUserId) return;
    setLoading(true);
    setError("");
    try {
      await api.post("/resend-otp", { temp_user_id: tempUserId });
    } catch (err) {
      const msg = err?.response?.data?.message || "Failed to resend code";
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
          alt="signup background" 
        />
      </div>

      {/* Right Form Section */}
      <div className="w-full md:w-1/2 flex items-center justify-center bg-white px-6">
        <Card className="w-full max-w-md p-6 shadow-none rounded-none border-none">
          <CardHeader>
            <h2 className="text-3xl font-semibold text-center">
              Create an Account
            </h2>
          </CardHeader>
          <CardContent>
            {!otpMode ? (
              <form className="flex flex-col gap-4" onSubmit={handleRegister}>
                {error && (
                  <div className="text-red-600 text-sm whitespace-pre-line">{error}</div>
                )}
                <Input name="full_name" type="text" placeholder="Full Name" required value={form.full_name} onChange={handleChange} />
                <Input name="phone" type="tel" placeholder="Phone Number" value={form.phone} onChange={handleChange} />
                <Input name="email" type="email" placeholder="Email" required value={form.email} onChange={handleChange} />
                <Input name="password" type="password" placeholder="Password" required value={form.password} onChange={handleChange} />
                <Input name="password_confirmation" type="password" placeholder="Confirm Password" required value={form.password_confirmation} onChange={handleChange} />

              {/* OR */}
              <div className="flex items-center my-4">
                <div className="flex-grow h-px bg-gray-300"></div>
                <span className="px-3 text-sm text-gray-500">OR</span>
                <div className="flex-grow h-px bg-gray-300"></div>
              </div>

              {/* Social Buttons */}
              <Button 
                className="w-full border border-black bg-white text-black hover:bg-gray-100"
              >
                Google
              </Button>
              <Button 
                className="w-full bg-black text-white hover:bg-gray-800"
              >
                Facebook
              </Button>
            </form>
            ) : (
              <div className="flex flex-col gap-4">
                {error && (
                  <div className="text-red-600 text-sm">{error}</div>
                )}
                <p className="text-sm text-gray-600">We sent a 6-digit code to your email. Enter it below to verify your account.</p>
                <Input type="text" inputMode="numeric" pattern="[0-9]{6}" maxLength={6} placeholder="Enter 6-digit code" value={otpCode} onChange={(e)=>setOtpCode(e.target.value)} />
                <Button disabled={loading || otpCode.length !== 6} onClick={handleVerify} className="w-full bg-black text-white hover:bg-gray-800">
                  {loading ? "Verifying..." : "Verify & Continue"}
                </Button>
                <Button variant="outline" onClick={handleResend} disabled={loading} className="w-full">
                  Resend Code
                </Button>
              </div>
            )}
          </CardContent>

          <CardFooter className="flex flex-col gap-3">
            {!otpMode ? (
              <Button type="submit" onClick={handleRegister} disabled={loading} className="w-full bg-black text-white hover:bg-gray-800">
                {loading ? "Submitting..." : "Next"}
              </Button>
            ) : null}
            <h2 className="text-sm">
              Already have an account?{" "}
              <Link to='/login' className="text-blue-500">
                Login
              </Link>
            </h2>
          </CardFooter>
        </Card>
      </div>
    </div>
  )
}
