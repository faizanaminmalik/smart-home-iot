import RPi.GPIO as GPIO
import urllib2
import sys
pins= int(sys.argv[1])
GPIO.setwarnings(False)
GPIO.setmode(GPIO.BOARD)
GPIO.setup(pin,GPIO.OUT)

GPIO.output(pins,False)
                

