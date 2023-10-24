import { isMobile } from 'mobile-device-detect';

export const textOrNumber = () => {
  return isMobile ? 'number' : 'text'
}
