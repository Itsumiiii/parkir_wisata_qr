import { useToast as useToastification } from 'vue-toastification'

export const useToast = () => {
  const toast = useToastification()

  const showToast = (message, type = 'default') => {
    switch (type) {
      case 'success':
        toast.success(message)
        break
      case 'error':
        toast.error(message)
        break
      case 'warning':
        toast.warning(message)
        break
      case 'info':
        toast.info(message)
        break
      default:
        toast(message)
        break
    }
  }

  return {
    showToast
  }
}