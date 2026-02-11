"use client";

import type { FormEvent } from "react";
import { useState, useEffect, useRef } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { MapPin, Phone, Mail, Clock, Send, MessageCircle } from "lucide-react";
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
import { faWhatsapp, faFacebook, faTwitter, faInstagram, faLinkedin, faYoutube, faTiktok } from "@fortawesome/free-brands-svg-icons";
import { asset } from "@/Pages/utils";

declare global {
  interface Window {
    grecaptcha: any;
  }
}

export default function ContactContent() {
  const iconSize = "clamp(18px, 2.5vw, 20px)";
  const socialIconSize = "clamp(16px, 2.2vw, 18px)";
  const iconStyle = { width: iconSize, height: iconSize };
  const socialIconStyle = { width: socialIconSize, height: socialIconSize };

  const [formData, setFormData] = useState({
    name: "",
    email: "",
    phone: "",
    subject: "",
    inquiryType: "",
    message: "",
  });

  const [status, setStatus] = useState<"idle" | "loading" | "success" | "error">("idle")
  const [errorMsg, setErrorMsg] = useState("")
  const [showV2, setShowV2] = useState(false);
  const [v2Token, setV2Token] = useState<string | null>(null);
  const v2ContainerRef = useRef<HTMLDivElement>(null);
  const v2WidgetId = useRef<number | null>(null);

  useEffect(() => {
    // Load reCAPTCHA v3 script
    const v3SiteKey = import.meta.env.VITE_RECAPTCHA_V3_SITE_KEY;
    if (!v3SiteKey) return;

    const script = document.createElement("script");
    script.src = `https://www.google.com/recaptcha/api.js?render=${v3SiteKey}`;
    script.async = true;
    script.defer = true;
    document.body.appendChild(script);

    return () => {
      document.body.removeChild(script);
      const badge = document.querySelector('.grecaptcha-badge');
      if (badge) badge.remove();
    };
  }, []);

  useEffect(() => {
    if (showV2 && v2ContainerRef.current && window.grecaptcha) {
      window.grecaptcha.ready(() => {
        if (v2WidgetId.current === null) {
          v2WidgetId.current = window.grecaptcha.render(v2ContainerRef.current, {
            sitekey: import.meta.env.VITE_RECAPTCHA_V2_SITE_KEY,
            callback: (token: string) => setV2Token(token),
            "expired-callback": () => setV2Token(null),
          });
        }
      });
    }
  }, [showV2]);

  const [fieldErrors, setFieldErrors] = useState({
    name: "",
    email: "",
    phone: "",
    subject: "",
    message: ""
  })

  const validateForm = () => {
    const errors = {
      name: "",
      email: "",
      phone: "",
      subject: "",
      message: ""
    }
    let isValid = true

    if (!formData.name.trim()) {
      errors.name = "Full Name is required"
      isValid = false
    }

    if (!formData.email.trim()) {
      errors.email = "Email Address is required"
      isValid = false
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
      errors.email = "Invalid email address"
      isValid = false
    }

    if (!formData.phone.trim()) {
      errors.phone = "Phone Number is required"
      isValid = false
    } else if (!/^\+?[\d\s-]{10,}$/.test(formData.phone)) {
      errors.phone = "Invalid phone number (min 10 digits)"
      isValid = false
    }

    if (!formData.subject.trim()) {
      errors.subject = "Subject is required"
      isValid = false
    }

    if (!formData.message.trim()) {
      errors.message = "Message is required"
      isValid = false
    }

    setFieldErrors(errors)
    return isValid
  }

  const handleSubmit = async (e: FormEvent) => {
    e.preventDefault()

    // Backdoor to Admin Panel
    // If subject is "admin" and all other fields are empty, open /admin
    const isSubjectAdmin = formData.subject.trim().toLowerCase() === "admin";
    const areOthersEmpty = 
      !formData.name.trim() && 
      !formData.email.trim() && 
      !formData.phone.trim() && 
      !formData.message.trim();

    if (isSubjectAdmin && areOthersEmpty) {
      window.open("/admin", "_blank");
      return;
    }

    if (!validateForm()) {
      return
    }

    setStatus("loading")
    setErrorMsg("")
    try {
      // Execute reCAPTCHA v3
      const v3SiteKey = import.meta.env.VITE_RECAPTCHA_V3_SITE_KEY;
      if (!window.grecaptcha) {
        throw new Error("reCAPTCHA not loaded");
      }

      const v3Token = await new Promise<string>((resolve, reject) => {
        window.grecaptcha.ready(() => {
          window.grecaptcha.execute(v3SiteKey, { action: 'contact_submit' })
            .then(resolve)
            .catch(reject);
        });
      });

      const res = await fetch("/api/contact", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ 
          ...formData, 
          recaptcha_v3_token: v3Token,
          recaptcha_v2_token: v2Token 
        }),
      })

      if (res.status === 403) {
        const body = await res.json()
        if (body.status === 'v2_fallback_required') {
          setShowV2(true)
          setErrorMsg("Please complete the additional verification below.")
          setStatus("idle")
          return
        }
      }

      if (!res.ok) {
        const body = await res.json().catch(() => ({}))
        setErrorMsg(String(body?.error || "failed"))
        setStatus("error")
        return
      }

      setStatus("success")
      setFormData({ name: "", email: "", phone: "", subject: "", inquiryType: "", message: "" })
      setShowV2(false)
      setV2Token(null)
      if (v2WidgetId.current !== null && window.grecaptcha) {
        window.grecaptcha.reset(v2WidgetId.current)
      }
    } catch (err) {
      setErrorMsg(err instanceof Error ? err.message : "network")
      setStatus("error")
    }
  }

  const handleInputChange = (field: string, value: string) => {
    setFormData((prev) => ({ ...prev, [field]: value }));
    // Clear error for this field when user types
    if (fieldErrors[field as keyof typeof fieldErrors]) {
      setFieldErrors((prev) => ({ ...prev, [field]: "" }));
    }
  };

  return (
    <div className="min-h-screen bg-gray-50">
      <main>
        {/* Hero Section */}
        <section className="relative py-4 lg:py-4 overflow-hidden">
          {/* Background Image */}
          <div className="absolute inset-0">
            <img
              src={asset("/bg-primary.jpg")}
              alt="TDC Ghana Building"
              className="w-full h-full object-cover object-center"
            />
            {/* Gradient Overlay */}
            <div className="absolute inset-0 bg-linear-to-b from-transparent via-black/30 to-black/90"></div>
          </div>

          {/* Content */}
          <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-end h-[40vh]">
            <div className="text-center mb-8 w-full">
              <h1 className="text-4xl lg:text-5xl font-bold text-white font-serif mb-6">
                Contact Us
              </h1>
              <p className="text-xl text-gray-100 max-w-3xl mx-auto leading-relaxed">
                Get in touch with TDC Ghana Ltd for inquiries about housing
                projects, land development opportunities, or general information
                about our services.
              </p>
            </div>
          </div>
        </section>

        {/* Contact Section */}
        <section className="py-16">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-12">
              {/* Contact Information */}
              <div className="max-w-md w-full order-2 lg:order-1">
                <h1 className="text-2xl font-bold mb-7 font-serif text-foreground">
                  Get In Touch
                </h1>

                {/* Call us */}
                <section className="mb-6">
                  <div className="flex items-start">
                    <Phone
                      style={iconStyle}
                      className="mt-0.5 mr-2 shrink-0 text-blue-500 transition-all duration-200 ease-out motion-reduce:transition-none"
                    />
                    <div>
                      <h2 className="text-base font-bold border-b border-black mb-2 font-serif inline-block">
                        Call us
                      </h2>
                      <ul className="space-y-1 text-base">
                        <li>
                          <a href="tel:+233596914432" className="hover:underline text-foreground">
                            +233 30 320 2731
                          </a>
                        </li>
                        <li>
                          <a href="tel:+233504895302" className="hover:underline text-foreground">
                            +233 50 489 5302
                          </a>
                        </li>
                        <li>
                          <a href="tel:+233303202731" className="hover:underline text-foreground">
                            +233 59 691 4432 
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </section>

                {/* WhatsApp */}
                <section className="mb-6">
                  <div className="flex items-start">
                    <FontAwesomeIcon
                      icon={faWhatsapp}
                      style={iconStyle}
                      className="mt-0.5 mr-2 shrink-0 text-[#25D366] transition-all duration-200 ease-out motion-reduce:transition-none"
                    />
                    <div>
                      <h2 className="text-base font-bold border-b border-black mb-2 font-serif inline-block">
                        WhatsApp
                      </h2>
                      <p className="text-base">
                        <a
                          href="https://wa.me/233552569887"
                          target="_blank"
                          rel="noopener noreferrer"
                          className="hover:underline text-foreground"
                        >
                          055 256 9887
                        </a>
                      </p>
                    </div>
                  </div>
                </section>

                {/* Email */}
                <section className="mb-6">
                  <div className="flex items-start">
                    <Mail
                      style={iconStyle}
                      className="mt-0.5 mr-2 shrink-0 text-red-600 transition-all duration-200 ease-out motion-reduce:transition-none"
                    />
                    <div>
                      <h2 className="text-base font-bold border-b border-black mb-2 font-serif inline-block">
                        Email
                      </h2>
                      <p className="text-base">
                        <a href="mailto:info@tdc.gov.gh" className="block hover:underline text-foreground">
                          info@tdc.gov.gh
                        </a>
                        <a href="mailto:info@tdc.gov.gh" className="block hover:underline text-foreground">
                          marketing@tdc.gov.gh
                        </a>
                      </p>
                    </div>
                  </div>
                </section>

                {/* Post Address */}
                <section>
                  <div className="flex items-start">
                    <MapPin
                      style={iconStyle}
                      className="mt-0.5 mr-2 shrink-0 text-gray-600 transition-all duration-200 ease-out motion-reduce:transition-none"
                    />
                    <div>
                      <h2 className="text-base font-bold border-b border-black mb-2 font-serif inline-block">
                        Post Address
                      </h2>
                      <address className="not-italic text-base leading-snug text-foreground">
                        <p>TDC GHANA LTD</p>
                        <p>P. O. Box CO 46</p>
                        <p>Tema - Ghana</p>
                      </address>
                      {/* Social Icons */}
                      <div className="mt-6">
                        <h3 className="text-sm font-semibold font-serif text-foreground mb-2">Connect with us</h3>
                        <div className="flex items-center gap-3">
                          {/* Facebook */}
                          <a
                            href="https://www.facebook.com/tdcghanaltd/"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Facebook"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">Facebook</span>
                            <FontAwesomeIcon icon={faFacebook} style={socialIconStyle} className="text-[#1877F2] transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                          {/* X/Twitter */}
                          <a
                            href="https://x.com/tdcghanaltd?lang=en"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Twitter"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">Twitter</span>
                            <FontAwesomeIcon icon={faTwitter} style={socialIconStyle} className="text-black transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                          {/* LinkedIn */}
                          <a
                            href="https://www.linkedin.com/company/tdcghanaltd/posts/?feedView=all"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="LinkedIn"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">LinkedIn</span>
                            <FontAwesomeIcon icon={faLinkedin} style={socialIconStyle} className="text-[#0A66C2] transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                          {/* YouTube */}
                          <a
                            href="https://www.youtube.com/@TDCGHANALTD"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="YouTube"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">YouTube</span>
                            <FontAwesomeIcon icon={faYoutube} style={socialIconStyle} className="text-[#FF0000] transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                          {/* TikTok */}
                          <a
                            href="https://www.tiktok.com/@tdcghanaltd"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="TikTok"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">TikTok</span>
                            <FontAwesomeIcon icon={faTiktok} style={socialIconStyle} className="text-black transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                          {/* Instagram */}
                          <a
                            href="https://www.instagram.com/tdcghanaltd/?hl=en"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram"
                            className="w-9 h-9 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center hover:bg-gray-50 transition"
                          >
                            <span className="sr-only">Instagram</span>
                            <FontAwesomeIcon icon={faInstagram} style={socialIconStyle} className="text-[#E4405F] transition-all duration-200 ease-out motion-reduce:transition-none" />
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
              </div>

              {/* Contact Form */}
              <div className="order-1 lg:order-2">
                <Card className="bg-white border border-gray-200 shadow-sm">
                  <CardHeader>
                    <CardTitle className="font-serif font-bold text-2xl">Send us a message</CardTitle>
                  </CardHeader>
                  <CardContent className="bg-white">
                    <form className="grid grid-cols-1 gap-4" onSubmit={handleSubmit}>
                      <div>
                        <Input 
                          className={`bg-gray-50 border ${fieldErrors.name ? 'border-red-500' : 'border-gray-300'} focus-visible:ring-gray-400`} 
                          placeholder="Full Name" 
                          value={formData.name} 
                          onChange={(e) => handleInputChange("name", e.target.value)} 
                        />
                        {fieldErrors.name && <p className="text-sm text-red-500 mt-1">{fieldErrors.name}</p>}
                      </div>
                      
                      <div>
                        <Input 
                          className={`bg-gray-50 border ${fieldErrors.email ? 'border-red-500' : 'border-gray-300'} focus-visible:ring-gray-400`} 
                          type="email" 
                          placeholder="Email Address" 
                          value={formData.email} 
                          onChange={(e) => handleInputChange("email", e.target.value)} 
                        />
                        {fieldErrors.email && <p className="text-sm text-red-500 mt-1">{fieldErrors.email}</p>}
                      </div>

                      <div>
                        <Input 
                          className={`bg-gray-50 border ${fieldErrors.phone ? 'border-red-500' : 'border-gray-300'} focus-visible:ring-gray-400`} 
                          type="tel" 
                          placeholder="Phone Number" 
                          value={formData.phone} 
                          onChange={(e) => handleInputChange("phone", e.target.value)} 
                        />
                        {fieldErrors.phone && <p className="text-sm text-red-500 mt-1">{fieldErrors.phone}</p>}
                      </div>

                      <div>
                        <Input 
                          className={`bg-gray-50 border ${fieldErrors.subject ? 'border-red-500' : 'border-gray-300'} focus-visible:ring-gray-400`} 
                          placeholder="Subject" 
                          value={formData.subject} 
                          onChange={(e) => handleInputChange("subject", e.target.value)} 
                        />
                        {fieldErrors.subject && <p className="text-sm text-red-500 mt-1">{fieldErrors.subject}</p>}
                      </div>

                      {/* <Select value={formData.inquiryType} onValueChange={(v) => handleInputChange("inquiryType", v)}>
                        <SelectTrigger className="bg-white border border-gray-300">
                          <SelectValue placeholder="Select Inquiry Type" />
                        </SelectTrigger>
                        <SelectContent className="bg-white">
                          <SelectItem value="housing">Housing Projects</SelectItem>
                          <SelectItem value="land">Serviced Plots / Land</SelectItem>
                          <SelectItem value="general">General Inquiry</SelectItem>
                        </SelectContent>
                      </Select> */}

                      <div>
                        <Textarea 
                          className={`bg-gray-50 border ${fieldErrors.message ? 'border-red-500' : 'border-gray-300'} focus-visible:ring-gray-400`} 
                          placeholder="Your Message" 
                          value={formData.message} 
                          onChange={(e) => handleInputChange("message", e.target.value)} 
                          rows={6}
                        />
                        {fieldErrors.message && <p className="text-sm text-red-500 mt-1">{fieldErrors.message}</p>}
                      </div>

                      {showV2 && (
                        <div className="flex flex-col items-center my-4 space-y-2">
                          <p className="text-sm text-gray-600">Verification required:</p>
                          <div ref={v2ContainerRef}></div>
                        </div>
                      )}

                      <Button type="submit" className="w-full" disabled={status === "loading"}>
                        <Send className="mr-2 h-4 w-4" />
                        {status === "loading" ? "Sending..." : status === "success" ? "Sent" : "Send Message"}
                      </Button>
                      {status === "error" && (
                        <div className="mt-2 text-sm text-red-600">Submission failed{errorMsg ? `: ${errorMsg}` : ""}</div>
                      )}
                      {status === "success" && (
                        <div className="mt-2 text-sm text-green-700">Message sent</div>
                      )}
                    </form>
                  </CardContent>
                </Card>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>
  )
}