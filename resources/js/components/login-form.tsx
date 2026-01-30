import { useEffect, useState } from 'react'
import { useForm } from '@inertiajs/react'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { EyeIcon, EyeSlashIcon, EnvelopeIcon, LockClosedIcon } from '@/assets/icons'

export default function LoginForm() {
  const { data, setData, post, processing, errors, reset } = useForm({
    email: '',
    password: '',
  })
  const [showPassword, setShowPassword] = useState(false)

  const onSubmit: React.FormEventHandler<HTMLFormElement> = (e) => {
    e.preventDefault()
    post('/login', {
      onFinish: () => reset('password'),
    })
  }

  return (
    <form onSubmit={onSubmit} className="space-y-6">
      {Object.keys(errors).length > 0 && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
          {Object.values(errors).map((error, idx) => (
            <div key={idx}>{error}</div>
          ))}
        </div>
      )}
      
      <div className="space-y-4">
        <div className="relative">
          <EnvelopeIcon className="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
          <Input
            id="email"
            name="email"
            type="email"
            value={data.email}
            onChange={(e) => setData('email', e.target.value)}
            required
            className="pl-10"
            placeholder="Email address"
          />
        </div>
        
        <div className="relative">
          <LockClosedIcon className="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" />
          <Input
            id="password"
            name="password"
            type={showPassword ? 'text' : 'password'}
            value={data.password}
            onChange={(e) => setData('password', e.target.value)}
            required
            className="pl-10 pr-10"
            placeholder="Password"
          />
          <button
            type="button"
            className="absolute right-3 top-1/2 transform -translate-y-1/2"
            onClick={() => setShowPassword(!showPassword)}
          >
            {showPassword ? (
              <EyeSlashIcon className="h-5 w-5 text-gray-400" />
            ) : (
              <EyeIcon className="h-5 w-5 text-gray-400" />
            )}
          </button>
        </div>
      </div>
      
      <Button type="submit" className="w-full" disabled={processing}>
        {processing ? 'Signing in...' : 'Sign In'}
      </Button>
    </form>
  )
}
